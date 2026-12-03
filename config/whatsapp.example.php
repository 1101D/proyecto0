<?php
/**
 * Configuración de avisos por WhatsApp (CallMeBot).
 *
 * 1. Copia este archivo como  config/whatsapp.php  (ese archivo NO se sube a GitHub).
 * 2. Activa CallMeBot siguiendo las instrucciones de https://www.callmebot.com/blog/free-api-whatsapp-messages/
 *    (agregas su número a tus contactos y le envías el mensaje de activación; te responde con tu apikey).
 * 3. Completa tus datos abajo.
 */

return [
    // Tu número con código de país, sin espacios. Ej: +56912345678
    'telefono' => '+569XXXXXXXX',

    // La apikey que te envía CallMeBot por WhatsApp.
    'apikey'   => 'TU_APIKEY',
];
