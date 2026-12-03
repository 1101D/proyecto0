<?php
/**
 * Respuestas del asistente del portafolio (sin IA, gratis).
 *
 * ✏️  EDITA AQUÍ tus horarios, disponibilidad, tarifas, etc.
 *
 * Cómo funciona cada tema:
 *  - 'boton'     → texto del botón rápido (déjalo en null para no mostrar botón).
 *  - 'palabras'  → palabras clave que activan la respuesta cuando el visitante escribe.
 *                  Escríbelas en minúscula y sin tildes. Sirven trozos de palabra:
 *                  'disponib' reconoce "disponible" y "disponibilidad".
 *  - 'respuesta' → lo que contesta el asistente. Usa \n para saltos de línea.
 *  - 'enlace'    → (opcional) botón con link debajo de la respuesta.
 *  - 'accion'    → (opcional) 'contacto' abre el formulario que te avisa por WhatsApp.
 */

return [
    'nombre'  => 'Asistente de Daniel',
    'saludo'  => "¡Hola! 👋 Soy el asistente de Daniel.\nPregúntame por su disponibilidad, horarios o servicios, o deja tu contacto y él te escribe.",

    'temas' => [
        [
            'id'        => 'disponibilidad',
            'boton'     => '📅 Disponibilidad',
            'palabras'  => ['disponib', 'cuando', 'empezar', 'comenzar', 'inicio', 'iniciar', 'inmediat', 'libre', 'urgente', 'alcanzas', 'tiempo completo', 'freelance'],
            'respuesta' => "✅ Daniel tiene disponibilidad inmediata.\nPuede comenzar un nuevo proyecto esta misma semana, tanto freelance como a tiempo completo.",
        ],
        [
            'id'        => 'horarios',
            'boton'     => '🕘 Horarios',
            'palabras'  => ['horario', 'hora', 'dias', 'atiende', 'atencion', 'fin de semana', 'sabado', 'domingo', 'jornada'],
            'respuesta' => "🕘 Horario de trabajo:\nLunes a viernes, de 9:00 a 18:00 (hora de Chile).\nPara urgencias se puede coordinar fuera de ese horario.",
        ],
        [
            'id'        => 'servicios',
            'boton'     => '🛠️ Servicios',
            'palabras'  => ['servicio', 'que haces', 'haces', 'ofreces', 'desarroll', 'pagina', 'web', 'sistema', 'app', 'aplicacion', 'api', 'movil'],
            'respuesta' => "🛠️ Daniel desarrolla:\n• Aplicaciones web a medida con Laravel y PHP\n• Paneles de administración e inventario\n• APIs REST\n• Apps móviles con Flutter\n• Mantenimiento y mejoras de sistemas existentes",
            'enlace'    => ['texto' => 'Ver proyectos', 'url' => '#proyectos'],
        ],
        [
            'id'        => 'tarifas',
            'boton'     => '💰 Tarifas',
            'palabras'  => ['precio', 'tarifa', 'costo', 'cuanto', 'cobras', 'valor', 'presupuesto', 'cotiza', 'pago'],
            'respuesta' => "💰 El valor depende del alcance de cada proyecto.\nDeja tu contacto con una breve descripción y Daniel te envía una cotización sin compromiso.",
            'accion'    => 'contacto',
        ],
        [
            'id'        => 'modalidad',
            'boton'     => null,
            'palabras'  => ['remoto', 'presencial', 'oficina', 'donde', 'ubicacion', 'ciudad', 'pais', 'chile', 'hibrido'],
            'respuesta' => "🌎 Daniel trabaja en modalidad remota desde Chile.\nTrabajo presencial o híbrido: se puede conversar según el proyecto.",
        ],
        [
            'id'        => 'tecnologias',
            'boton'     => null,
            'palabras'  => ['laravel', 'php', 'mysql', 'postgres', 'vue', 'flutter', 'docker', 'tecnolog', 'stack', 'lenguaje', 'framework', 'ia', 'inteligencia'],
            'respuesta' => "💻 Tecnologías principales:\nPHP, Laravel, MySQL, PostgreSQL, Livewire, Vue.js, Tailwind CSS, Flutter, Docker y Git.\nTambién trabaja con herramientas de IA para desarrollar más rápido.",
        ],
        [
            'id'        => 'contacto',
            'boton'     => '💬 Hablar con Daniel',
            'palabras'  => ['contact', 'reunion', 'agendar', 'llamada', 'llamar', 'hablar', 'whatsapp', 'contratar', 'correo', 'email', 'telefono', 'numero'],
            'respuesta' => "¡Genial! Déjame tus datos y Daniel recibirá tu mensaje al instante en su WhatsApp 📲",
            'accion'    => 'contacto',
        ],
    ],

    // Cuando no se reconoce la pregunta.
    'sin_respuesta' => "Esa pregunta no la tengo resuelta 🤔, pero Daniel puede contestarte directamente.\n¿Quieres dejarle tu contacto?",

    // Mensaje tras enviar el formulario.
    'gracias' => "¡Listo, {nombre}! ✅ Daniel ya recibió tu mensaje y te contactará pronto.",
];
