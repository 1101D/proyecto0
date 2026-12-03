<?php
/**
 * Recibe los contactos del asistente del portafolio y te avisa por WhatsApp (CallMeBot).
 * Cada contacto también se guarda en storage/contactos.log.php por si el aviso falla.
 */
declare(strict_types=1);

date_default_timezone_set('America/Santiago');
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

const MAX_ENVIOS_POR_HORA = 5;
const RAIZ = __DIR__ . '/..';

function responder(int $codigo, array $datos): never
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function texto(mixed $valor, int $max): string
{
    if (!is_string($valor)) {
        return '';
    }
    $limpio = trim(preg_replace('/[\x00-\x09\x0B-\x1F\x7F]/u', '', $valor) ?? '');
    return mb_substr($limpio, 0, $max);
}

/** Limita envíos por IP para que nadie llene tu WhatsApp de spam. */
function superaLimite(string $ip): bool
{
    $archivo = sys_get_temp_dir() . '/portafolio_contacto_' . hash('sha256', $ip) . '.json';
    $ahora = time();
    $envios = is_file($archivo) ? (json_decode((string) file_get_contents($archivo), true) ?: []) : [];
    $envios = array_values(array_filter($envios, fn ($t) => is_int($t) && $t > $ahora - 3600));

    if (count($envios) >= MAX_ENVIOS_POR_HORA) {
        return true;
    }
    $envios[] = $ahora;
    file_put_contents($archivo, json_encode($envios), LOCK_EX);
    return false;
}

/** Guarda el contacto. El archivo empieza con "<?php exit;" para que no se pueda leer desde el navegador. */
function guardarContacto(array $contacto): void
{
    $dir = RAIZ . '/storage';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    $archivo = $dir . '/contactos.log.php';
    if (!is_file($archivo)) {
        file_put_contents($archivo, "<?php exit; ?>\n");
    }
    file_put_contents($archivo, json_encode($contacto, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
}

/** Envía el aviso por CallMeBot. Devuelve 'enviado', 'no_configurado' o 'fallo'. */
function avisarPorWhatsApp(string $mensaje): string
{
    $config = is_file(RAIZ . '/config/whatsapp.php') ? require RAIZ . '/config/whatsapp.php' : null;
    $telefono = is_array($config) ? (string) ($config['telefono'] ?? '') : '';
    $apikey = is_array($config) ? (string) ($config['apikey'] ?? '') : '';

    if ($telefono === '' || $apikey === '' || str_contains($telefono, 'X') || $apikey === 'TU_APIKEY') {
        return 'no_configurado';
    }

    $url = 'https://api.callmebot.com/whatsapp.php?' . http_build_query([
        'phone'  => $telefono,
        'text'   => $mensaje,
        'apikey' => $apikey,
    ], '', '&', PHP_QUERY_RFC3986);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CONNECTTIMEOUT => 5,
    ]);
    $cuerpo = curl_exec($ch);
    $codigo = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    if ($cuerpo === false || $codigo < 200 || $codigo >= 300 || stripos((string) $cuerpo, 'error') !== false) {
        error_log('[contacto] CallMeBot falló: HTTP ' . $codigo . ' ' . $error . ' ' . mb_substr(strip_tags((string) $cuerpo), 0, 200));
        return 'fallo';
    }
    return 'enviado';
}

// --- Petición ---------------------------------------------------------------

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    responder(405, ['ok' => false, 'error' => 'Método no permitido.']);
}

$bruto = file_get_contents('php://input', false, null, 0, 20000);
$datos = json_decode((string) $bruto, true);
if (!is_array($datos)) {
    responder(400, ['ok' => false, 'error' => 'Solicitud inválida.']);
}

// Campo trampa: los humanos no lo ven, los bots lo rellenan.
if (texto($datos['sitio_web'] ?? '', 200) !== '') {
    responder(200, ['ok' => true]);
}

$nombre   = texto($datos['nombre'] ?? '', 80);
$contacto = texto($datos['contacto'] ?? '', 120);
$mensaje  = texto($datos['mensaje'] ?? '', 600);
$preguntas = [];
foreach (array_slice(is_array($datos['preguntas'] ?? null) ? $datos['preguntas'] : [], -6) as $p) {
    $p = texto($p, 160);
    if ($p !== '') {
        $preguntas[] = $p;
    }
}

if (mb_strlen($nombre) < 2) {
    responder(422, ['ok' => false, 'error' => 'Escribe tu nombre.']);
}
$esEmail = filter_var($contacto, FILTER_VALIDATE_EMAIL) !== false;
$esTelefono = (bool) preg_match('/^\+?[\d\s\-().]{8,20}$/', $contacto);
if (!$esEmail && !$esTelefono) {
    responder(422, ['ok' => false, 'error' => 'Escribe un correo o teléfono válido.']);
}

if (superaLimite($_SERVER['REMOTE_ADDR'] ?? 'desconocida')) {
    responder(429, ['ok' => false, 'error' => 'Ya recibimos varios mensajes tuyos. Intenta de nuevo en un rato.']);
}

$lineas = [
    '🔔 Nuevo contacto desde tu portafolio',
    '',
    '👤 ' . $nombre,
    ($esEmail ? '📧 ' : '📱 ') . $contacto,
];
if ($mensaje !== '') {
    $lineas[] = '';
    $lineas[] = '💬 ' . $mensaje;
}
if ($preguntas) {
    $lineas[] = '';
    $lineas[] = '❓ Preguntó al asistente:';
    foreach ($preguntas as $p) {
        $lineas[] = '• ' . $p;
    }
}

$estado = avisarPorWhatsApp(implode("\n", $lineas));

guardarContacto([
    'fecha'     => date('c'),
    'nombre'    => $nombre,
    'contacto'  => $contacto,
    'mensaje'   => $mensaje,
    'preguntas' => $preguntas,
    'whatsapp'  => $estado,
]);

responder(200, ['ok' => true]);
