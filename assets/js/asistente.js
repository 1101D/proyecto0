/**
 * Asistente del portafolio: responde con reglas y palabras clave (sin IA)
 * y envía los contactos a api/contacto.php, que te avisa por WhatsApp.
 */
document.addEventListener('DOMContentLoaded', () => {
    const fuente = document.getElementById('asistente-data');
    const raiz = document.querySelector('.asistente');
    if (!fuente || !raiz) return;

    const config = JSON.parse(fuente.textContent);
    const toggle = raiz.querySelector('.asistente-toggle');
    const panel = raiz.querySelector('.asistente-panel');
    const mensajes = raiz.querySelector('.asistente-mensajes');
    const form = raiz.querySelector('.asistente-input');
    const input = form.querySelector('input');
    const preguntas = [];
    let iniciado = false;

    const normalizar = (t) => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9ñ\s]/g, ' ');

    const bajarScroll = () => { mensajes.scrollTop = mensajes.scrollHeight; };

    const burbuja = (texto, quien) => {
        const div = document.createElement('div');
        div.className = `burbuja burbuja-${quien}`;
        div.textContent = texto;
        mensajes.appendChild(div);
        bajarScroll();
        return div;
    };

    const escribiendo = () => {
        const div = document.createElement('div');
        div.className = 'burbuja burbuja-bot escribiendo';
        div.innerHTML = '<span></span><span></span><span></span>';
        mensajes.appendChild(div);
        bajarScroll();
        return div;
    };

    const botones = () => {
        const cont = document.createElement('div');
        cont.className = 'asistente-chips';
        config.temas.filter((t) => t.boton).forEach((tema) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = tema.boton;
            b.addEventListener('click', () => {
                preguntas.push(tema.boton.replace(/^\W+\s*/u, ''));
                burbuja(tema.boton, 'usuario');
                responderTema(tema);
            });
            cont.appendChild(b);
        });
        mensajes.appendChild(cont);
        bajarScroll();
    };

    const enlace = (datos) => {
        const a = document.createElement('a');
        a.className = 'asistente-enlace';
        a.href = datos.url;
        a.textContent = `${datos.texto} →`;
        a.addEventListener('click', () => { if (datos.url.startsWith('#')) cerrar(); });
        mensajes.appendChild(a);
    };

    // El bot "escribe" un momento antes de responder, para que se sienta natural.
    const decir = (texto, despues) => {
        const indicador = escribiendo();
        const demora = Math.min(400 + texto.length * 8, 1300);
        setTimeout(() => {
            indicador.remove();
            burbuja(texto, 'bot');
            despues?.();
            bajarScroll();
        }, demora);
    };

    const responderTema = (tema) => {
        decir(tema.respuesta, () => {
            if (tema.enlace) enlace(tema.enlace);
            if (tema.accion === 'contacto') formularioContacto();
            else botones();
        });
    };

    const buscarTema = (texto) => {
        const t = ` ${normalizar(texto).replace(/\s+/g, ' ')} `;
        // Cada palabra clave debe estar al inicio de una palabra ("hora" no calza con "ahora");
        // las de 1-2 letras ("ia") deben ser la palabra completa.
        const calza = (p) => (p.length <= 2 ? t.includes(` ${p} `) : t.includes(` ${p}`));
        let mejor = null;
        let puntaje = 0;
        config.temas.forEach((tema) => {
            const aciertos = tema.palabras.filter(calza).length;
            if (aciertos > puntaje) { mejor = tema; puntaje = aciertos; }
        });
        return mejor;
    };

    const responderTexto = (texto) => {
        preguntas.push(texto);
        const t = normalizar(texto).trim();

        if (/^(hola|buenas|buenos dias|buenas tardes|buenas noches|hey|holi)\b/.test(t) && t.split(/\s+/).length <= 3) {
            decir('¡Hola! 😊 ¿Qué te gustaría saber?', botones);
            return;
        }
        if (/^(gracias|muchas gracias|ok|vale|perfecto|genial)\b/.test(t) && t.split(/\s+/).length <= 3) {
            decir('¡De nada! Si necesitas algo más, aquí estoy 🙌', botones);
            return;
        }

        const tema = buscarTema(texto);
        if (tema) {
            responderTema(tema);
        } else {
            decir(config.sin_respuesta, () => {
                const cont = document.createElement('div');
                cont.className = 'asistente-chips';
                const si = document.createElement('button');
                si.type = 'button';
                si.textContent = '📲 Sí, dejar mi contacto';
                si.addEventListener('click', () => { cont.remove(); formularioContacto(); });
                const no = document.createElement('button');
                no.type = 'button';
                no.textContent = 'Ver otras opciones';
                no.addEventListener('click', () => { cont.remove(); botones(); });
                cont.append(si, no);
                mensajes.appendChild(cont);
                bajarScroll();
            });
        }
    };

    const formularioContacto = () => {
        const f = document.createElement('form');
        f.className = 'asistente-form';
        f.innerHTML = `
            <input name="nombre" placeholder="Tu nombre" maxlength="80" required autocomplete="name">
            <input name="contacto" placeholder="Correo o teléfono" maxlength="120" required autocomplete="email">
            <textarea name="mensaje" placeholder="¿En qué te puede ayudar? (opcional)" maxlength="600" rows="2"></textarea>
            <input name="sitio_web" class="trampa" tabindex="-1" autocomplete="off" aria-hidden="true">
            <button type="submit">Enviar a Daniel 📲</button>
            <p class="asistente-error" role="alert"></p>
        `;
        f.addEventListener('submit', async (e) => {
            e.preventDefault();
            const boton = f.querySelector('button');
            const error = f.querySelector('.asistente-error');
            const datos = Object.fromEntries(new FormData(f));
            datos.preguntas = preguntas.slice(-6);

            boton.disabled = true;
            boton.textContent = 'Enviando…';
            error.textContent = '';

            try {
                const res = await fetch('api/contacto.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(datos),
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok || !json.ok) throw new Error(json.error || 'No se pudo enviar. Intenta de nuevo.');

                f.remove();
                decir(config.gracias.replace('{nombre}', datos.nombre.trim().split(' ')[0]), botones);
            } catch (err) {
                error.textContent = err.message;
                boton.disabled = false;
                boton.textContent = 'Enviar a Daniel 📲';
            }
        });
        mensajes.appendChild(f);
        bajarScroll();
        f.querySelector('input').focus();
    };

    const abrir = () => {
        raiz.classList.add('abierto');
        toggle.setAttribute('aria-expanded', 'true');
        panel.hidden = false;
        if (!iniciado) {
            iniciado = true;
            decir(config.saludo, botones);
        }
        setTimeout(() => input.focus(), 50);
    };

    const cerrar = () => {
        raiz.classList.remove('abierto');
        toggle.setAttribute('aria-expanded', 'false');
        panel.hidden = true;
    };

    toggle.addEventListener('click', () => (raiz.classList.contains('abierto') ? cerrar() : abrir()));
    raiz.querySelector('.asistente-cerrar').addEventListener('click', cerrar);
    document.querySelectorAll('[data-abrir-asistente]').forEach((el) => el.addEventListener('click', (e) => { e.preventDefault(); abrir(); }));

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const texto = input.value.trim();
        if (!texto) return;
        input.value = '';
        burbuja(texto, 'usuario');
        responderTexto(texto);
    });

    // Invitación discreta a los pocos segundos.
    setTimeout(() => { if (!iniciado) raiz.classList.add('invitar'); }, 6000);
});
