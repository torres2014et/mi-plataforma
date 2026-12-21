/**
 * Primitivas de interacción del design system compartido:
 *  - [data-reveal]: fade-up al entrar en viewport (IntersectionObserver único).
 *  - .card-interactive: spotlight + tilt 3D que sigue el mouse (listener
 *    delegado único, sin registrar un listener por tarjeta).
 *
 * Se importa una sola vez desde app.js. Ambas se auto-inicializan en DOM
 * listo y vuelven a engancharse tras cada `htmx`/navegación Alpine si hiciera
 * falta (hoy no aplica: MPA de Laravel, cada carga de página reinicia el JS).
 */

function initScrollReveal() {
    const elementos = document.querySelectorAll('[data-reveal]');
    if (!elementos.length) return;

    if (!('IntersectionObserver' in window)) {
        elementos.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entradas) => {
            entradas.forEach((entrada) => {
                if (!entrada.isIntersecting) return;
                const el = entrada.target;
                const delay = el.getAttribute('data-reveal-delay');
                el.style.animationDelay = delay ? `${delay}ms` : '0ms';
                el.classList.add('is-visible');
                observer.unobserve(el);
                // Al terminar, soltamos la animación: con fill "forwards" se
                // quedaba fijando transform y anulaba el hover (-translate-y)
                // y el tilt 3D de .card-interactive.
                el.addEventListener('animationend', (ev) => {
                    if (ev.target !== el || !el.hasAttribute('data-reveal')) return;
                    if (ev.animationName !== 'revealUp' && ev.animationName !== 'vtIn') return;
                    el.removeAttribute('data-reveal');
                    el.classList.remove('is-visible');
                    el.style.animationDelay = '';
                });
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    elementos.forEach((el) => observer.observe(el));
}

function initCardInteractive() {
    if (!document.querySelector('.card-interactive')) return;
    if (window.matchMedia('(hover: none)').matches) return; // táctil: sin tilt

    const MAX_TILT = 5; // grados — sutil, no gimmick

    // Un único listener delegado en document (no uno por tarjeta): más barato
    // con grids grandes (20+ restaurantes) y sirve tarjetas que se agreguen
    // después sin volver a inicializar nada.
    document.addEventListener(
        'mousemove',
        (e) => {
            const tarjeta = e.target.closest('.card-interactive');
            if (!tarjeta) return;
            const rect = tarjeta.getBoundingClientRect();
            const px = (e.clientX - rect.left) / rect.width;
            const py = (e.clientY - rect.top) / rect.height;

            tarjeta.style.setProperty('--x', `${px * 100}%`);
            tarjeta.style.setProperty('--y', `${py * 100}%`);
            tarjeta.style.setProperty('--ry', `${(px - 0.5) * MAX_TILT * 2}deg`);
            tarjeta.style.setProperty('--rx', `${(0.5 - py) * MAX_TILT * 2}deg`);
        },
        { passive: true }
    );

    document.addEventListener(
        'mouseout',
        (e) => {
            const tarjeta = e.target.closest('.card-interactive');
            if (!tarjeta) return;
            if (tarjeta.contains(e.relatedTarget)) return; // se movió dentro de la misma tarjeta
            tarjeta.style.setProperty('--rx', '0deg');
            tarjeta.style.setProperty('--ry', '0deg');
        },
        { passive: true }
    );
}

const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Barra fina de progreso arriba de la página al navegar (clic en enlace
 * interno o envío de formulario). En una app multipágina el navegador no
 * da otra señal de "cargando" dentro de la página.
 */
function initNavProgress() {
    const barra = document.createElement('div');
    barra.className = 'nav-progress';
    barra.setAttribute('aria-hidden', 'true');
    document.body.appendChild(barra);

    const iniciar = () => {
        barra.classList.remove('is-loading');
        void barra.offsetWidth; // reinicia la transición
        barra.classList.add('is-loading');
    };

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const a = e.target.closest('a[href]');
        if (!a || a.target === '_blank' || a.hasAttribute('download')) return;
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin) return;
        if (url.pathname === location.pathname && url.search === location.search && url.hash) return; // ancla
        // Alpine u otros scripts pueden cancelar la navegación: revisamos tras el ciclo.
        setTimeout(() => { if (!e.defaultPrevented) iniciar(); }, 0);
    });

    document.addEventListener('submit', (e) => {
        setTimeout(() => { if (!e.defaultPrevented) iniciar(); }, 0);
    });

    // Al volver con "atrás" (bfcache) la barra no debe quedar a medias.
    window.addEventListener('pageshow', () => barra.classList.remove('is-loading'));
}

/** Onda que nace donde se pulsa un botón del design system. */
function initRipple() {
    if (reduceMotion()) return;
    document.addEventListener('pointerdown', (e) => {
        const btn = e.target.closest('.btn-primary, .btn-secondary, .btn-danger, .btn-ghost');
        if (!btn || btn.disabled) return;
        const rect = btn.getBoundingClientRect();
        const size = Math.hypot(rect.width, rect.height) * 2;
        const onda = document.createElement('span');
        onda.className = 'btn-ripple';
        onda.style.width = onda.style.height = `${size}px`;
        onda.style.left = `${e.clientX - rect.left}px`;
        onda.style.top = `${e.clientY - rect.top}px`;
        btn.appendChild(onda);
        onda.addEventListener('animationend', () => onda.remove());
    }, { passive: true });
}

/** Las fotos del contenido aparecen con un fundido suave al terminar de cargar. */
function initImageFade() {
    if (reduceMotion()) return;
    document.querySelectorAll('main img').forEach((img) => {
        if (img.complete && img.naturalWidth > 0) return; // ya estaba en caché
        img.classList.add('img-loading');
        const mostrar = () => {
            img.classList.remove('img-loading');
            img.classList.add('img-in');
            img.addEventListener('animationend', () => img.classList.remove('img-in'), { once: true });
        };
        img.addEventListener('load', mostrar, { once: true });
        img.addEventListener('error', () => img.classList.remove('img-loading'), { once: true });
    });
}

/**
 * [data-countup]: el número del elemento cuenta desde 0 al entrar en
 * pantalla. Respeta el formato ya impreso por Blade ("$1.250.000", "42").
 */
function initCountUp() {
    const elementos = document.querySelectorAll('[data-countup]');
    if (!elementos.length || reduceMotion() || !('IntersectionObserver' in window)) return;

    // Un dashboard se abre muchas veces al día: contar en cada visita cansa.
    // Solo la primera vez por pestaña/sesión para cada página.
    const clave = `mp_countup:${location.pathname}`;
    try {
        if (sessionStorage.getItem(clave)) return;
        sessionStorage.setItem(clave, '1');
    } catch (_) { /* sessionStorage bloqueado: animar igual */ }

    const formato = new Intl.NumberFormat('es-CO', { maximumFractionDigits: 0 });

    const animar = (el) => {
        const texto = el.textContent.trim();
        const match = texto.match(/^(\D*)([\d.]+)(.*)$/);
        if (!match) return;
        const [, prefijo, numeroTxt, sufijo] = match;
        const destino = parseInt(numeroTxt.replace(/\./g, ''), 10);
        if (!destino) return;

        const duracion = Math.min(1400, 600 + destino.toString().length * 120);
        const inicio = performance.now();
        const paso = (ahora) => {
            const t = Math.min(1, (ahora - inicio) / duracion);
            const eased = 1 - Math.pow(1 - t, 4); // ease-out quart
            el.textContent = `${prefijo}${formato.format(Math.round(destino * eased))}${sufijo}`;
            if (t < 1) requestAnimationFrame(paso);
            else el.textContent = texto; // termina exactamente en el valor original
        };
        requestAnimationFrame(paso);
    };

    const observer = new IntersectionObserver((entradas) => {
        entradas.forEach((entrada) => {
            if (!entrada.isIntersecting) return;
            observer.unobserve(entrada.target);
            animar(entrada.target);
        });
    }, { threshold: 0.4 });

    elementos.forEach((el) => observer.observe(el));
}

/**
 * form[data-una-vez]: el botón pulsado muestra un spinner y el formulario
 * no se envía dos veces (doble toque con mala señal = acción repetida).
 * Al volver con "atrás" (bfcache) el botón queda usable de nuevo.
 */
function initEnvioUnico() {
    document.addEventListener('submit', (e) => {
        const form = e.target.closest('form[data-una-vez]');
        if (!form) return;
        if (form.dataset.enviando) { e.preventDefault(); return; }
        // Otro listener (p. ej. un confirm()) pudo cancelar el envío.
        setTimeout(() => {
            if (e.defaultPrevented) return;
            form.dataset.enviando = '1';
            const btn = e.submitter || form.querySelector('[type=submit]');
            if (btn) {
                btn.classList.add('is-busy');
                btn.setAttribute('aria-busy', 'true');
            }
        }, 0);
    });

    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;
        document.querySelectorAll('form[data-una-vez]').forEach((form) => {
            delete form.dataset.enviando;
            form.querySelectorAll('.is-busy').forEach((b) => {
                b.classList.remove('is-busy');
                b.removeAttribute('aria-busy');
            });
        });
    });
}

/**
 * Luz que sigue al mouse sobre la cuadrícula del hero (.hero-luz dentro de
 * [data-hero-luz]). Solo en portada, con mouse fino y sin reducción de
 * movimiento. Un requestAnimationFrame por cuadro, no por evento.
 */
function initHeroLuz() {
    const zona = document.querySelector('[data-hero-luz]');
    const luz = zona && zona.querySelector('.hero-luz');
    if (!luz || reduceMotion() || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    let x = 0, y = 0, pendiente = false;
    zona.addEventListener('pointermove', (e) => {
        const r = zona.getBoundingClientRect();
        x = e.clientX - r.left;
        y = e.clientY - r.top;
        luz.classList.add('activa');
        if (pendiente) return;
        pendiente = true;
        requestAnimationFrame(() => {
            luz.style.setProperty('--mx', `${x}px`);
            luz.style.setProperty('--my', `${y}px`);
            pendiente = false;
        });
    }, { passive: true });
    zona.addEventListener('pointerleave', () => luz.classList.remove('activa'));
}

document.addEventListener('DOMContentLoaded', () => {
    initHeroLuz();
    initEnvioUnico();
    initScrollReveal();
    initCardInteractive();
    initNavProgress();
    initRipple();
    initImageFade();
    initCountUp();
});
