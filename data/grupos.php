<?php
/**
 * Títulos de la galería de proyectos.
 * La galería tiene 24 espacios en grupos de 6: cada título va sobre un grupo,
 * en el mismo orden en que aparecen los proyectos de data/projects.php.
 * Los espacios sin proyecto se muestran como "Próximo proyecto".
 *
 * ✏️  EDITA AQUÍ los títulos.
 */

return [
    'espacios'          => 24, // espacios por página (la página 2 se abre con el segundo botón)
    'por_grupo'         => 6,  // proyectos por título
    'grupos_visibles'   => 2,  // grupos que se ven antes de apretar "Ver más"

    'titulos' => [
        'Proyectos destacados',
        'Aplicaciones web',
        'APIs y servicios',
        'Más proyectos',
        // Página 2 (proyectos.php)
        'Proyectos personales',
        'Experimentos',
        'Colaboraciones',
        'Archivo',
    ],
];
