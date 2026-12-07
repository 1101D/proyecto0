<?php
/**
 * Datos y funciones que comparten index.php y proyectos.php.
 */
declare(strict_types=1);

$perfil    = require __DIR__ . '/../data/perfil.php';
$proyectos = require __DIR__ . '/../data/projects.php';
$asistente = require __DIR__ . '/../data/asistente.php';
$galeria   = require __DIR__ . '/../data/grupos.php';

function e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function tieneEnlace(string $url): bool
{
    return $url !== '' && $url !== '#';
}

// Los proyectos con demo en vivo van primero y se destacan.
usort($proyectos, fn ($a, $b) => (int) tieneEnlace($b['demo']) <=> (int) tieneEnlace($a['demo']));
