document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Menú móvil
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');

    navToggle?.addEventListener('click', () => {
        navLinks.classList.toggle('open');
    });

    navLinks?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => navLinks.classList.remove('open'));
    });

    // Header y barra de progreso al hacer scroll
    const header = document.querySelector('.site-header');
    const progress = document.querySelector('.scroll-progress');

    const onScroll = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = max > 0 ? window.scrollY / max : 0;
        if (progress) progress.style.transform = `scaleX(${ratio})`;
        header?.classList.toggle('scrolled', window.scrollY > 10);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Resalta el enlace de la sección visible
    const sections = document.querySelectorAll('main section[id]');
    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navLinks?.querySelectorAll('a').forEach((a) => {
                a.classList.toggle('active', a.getAttribute('href') === `#${entry.target.id}`);
            });
        });
    }, { rootMargin: '-45% 0px -50% 0px' });
    sections.forEach((s) => sectionObserver.observe(s));

    // Aparición de elementos al hacer scroll
    const reveals = document.querySelectorAll('.reveal');
    if (reduceMotion || !('IntersectionObserver' in window)) {
        reveals.forEach((el) => el.classList.add('visible'));
    } else {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.gallery-grid .reveal').forEach((el, i) => {
            el.style.transitionDelay = `${(i % 3) * 90}ms`;
        });
        reveals.forEach((el) => revealObserver.observe(el));
    }

    // Texto que se escribe solo en el hero
    const typed = document.querySelector('.typed');
    if (typed && !reduceMotion) {
        let roles = [];
        try { roles = JSON.parse(typed.dataset.roles || '[]'); } catch { roles = []; }

        if (roles.length > 1) {
            let rol = 0;
            let letra = roles[0].length;
            let borrando = true;

            const tick = () => {
                const actual = roles[rol];
                letra += borrando ? -1 : 1;
                typed.textContent = actual.slice(0, letra);

                let espera = borrando ? 35 : 70;
                if (!borrando && letra === actual.length) {
                    borrando = true;
                    espera = 2200;
                } else if (borrando && letra === 0) {
                    borrando = false;
                    rol = (rol + 1) % roles.length;
                    espera = 300;
                }
                setTimeout(tick, espera);
            };
            setTimeout(tick, 2500);
        }
    }

    // Contadores animados
    const counters = document.querySelectorAll('.stat-num[data-count]');
    const animarContador = (el) => {
        const objetivo = parseInt(el.dataset.count, 10) || 0;
        if (reduceMotion) { el.textContent = objetivo; return; }
        const inicio = performance.now();
        const duracion = 1400;
        const paso = (ahora) => {
            const t = Math.min((ahora - inicio) / duracion, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = Math.round(objetivo * eased);
            if (t < 1) requestAnimationFrame(paso);
        };
        requestAnimationFrame(paso);
    };
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            animarContador(entry.target);
            counterObserver.unobserve(entry.target);
        });
    }, { threshold: 0.6 });
    counters.forEach((c) => counterObserver.observe(c));

    // Filtro de galería
    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.project-card');
    const emptyState = document.querySelector('.empty-state');

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            filterButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');

            const filtro = btn.dataset.filter;
            let visibles = 0;
            document.querySelector('#proyectos')?.classList.toggle('gallery-filtrada', filtro !== 'todos');

            cards.forEach((card) => {
                const coincide = filtro === 'todos' || card.dataset.categoria === filtro;
                card.style.display = coincide ? '' : 'none';
                if (coincide) visibles++;
            });

            if (emptyState) {
                emptyState.style.display = visibles === 0 ? 'block' : 'none';
            }
        });
    });

    // Botón "Ver más" de la galería
    const verMas = document.querySelector('.ver-mas-btn');
    verMas?.addEventListener('click', () => {
        const abierto = verMas.getAttribute('aria-expanded') === 'true';
        document.querySelectorAll('.project-group[data-extra]').forEach((grupo) => {
            grupo.classList.toggle('is-hidden', abierto);
        });
        verMas.setAttribute('aria-expanded', String(!abierto));
        verMas.innerHTML = abierto ? 'Ver más proyectos &darr;' : 'Ver menos &uarr;';
        if (abierto) document.querySelector('#proyectos')?.scrollIntoView({ behavior: 'smooth' });
    });

    // Brillo que sigue al cursor en las tarjetas
    cards.forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mx', `${e.clientX - r.left}px`);
            card.style.setProperty('--my', `${e.clientY - r.top}px`);
        });
    });

    // Modal de detalle de proyecto
    const modalOverlay = document.querySelector('.modal-overlay');
    const modalImg = modalOverlay?.querySelector('img');
    const modalTitle = modalOverlay?.querySelector('.modal-title');
    const modalDesc = modalOverlay?.querySelector('.modal-desc');
    const modalStack = modalOverlay?.querySelector('.modal-stack');
    const modalDemo = modalOverlay?.querySelector('.modal-demo');
    const modalRepo = modalOverlay?.querySelector('.modal-repo');
    const modalCredentials = modalOverlay?.querySelector('.modal-credentials');

    const tieneEnlace = (url) => url && url !== '#';

    const crearCode = (texto) => {
        const code = document.createElement('code');
        code.textContent = texto;
        return code;
    };

    const abrirModal = (card) => {
        const data = card.dataset;
        modalImg.src = data.imagen;
        modalImg.alt = data.titulo;
        modalTitle.textContent = data.titulo;
        modalDesc.textContent = data.descripcion;

        modalStack.replaceChildren(...data.stack.split('|').map((tech) => {
            const li = document.createElement('li');
            li.textContent = tech;
            return li;
        }));

        modalDemo.href = data.demo;
        modalDemo.style.display = tieneEnlace(data.demo) ? '' : 'none';
        modalRepo.href = data.repo;
        modalRepo.style.display = tieneEnlace(data.repo) ? '' : 'none';

        if (data.demoEmail && data.demoPassword) {
            modalCredentials.replaceChildren('Demo: ', crearCode(data.demoEmail), ' / ', crearCode(data.demoPassword));
            modalCredentials.style.display = '';
        } else {
            modalCredentials.style.display = 'none';
        }

        modalOverlay.classList.add('open');
    };

    const cerrarModal = () => modalOverlay.classList.remove('open');

    cards.forEach((card) => {
        card.addEventListener('click', () => abrirModal(card));
    });

    modalOverlay?.querySelector('.modal-close')?.addEventListener('click', cerrarModal);
    modalOverlay?.addEventListener('click', (e) => {
        if (e.target === modalOverlay) cerrarModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') cerrarModal();
    });
});
