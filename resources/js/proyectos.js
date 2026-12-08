// /proyectos en escritorio: indice + detalle.
// Clic o flechas arriba/abajo cambian el proyecto visible; el hash (#vanadio) permite enlazar
// directo a uno. En celular la vista usa <details> nativo y no necesita este script.
// Vanilla JS, sin dependencias (cumple la CSP script-src 'self' via el bundle de Vite).

const raiz = document.querySelector('[data-proyectos]');

if (raiz) {
    const botones = [...raiz.querySelectorAll('[data-proyecto]')];
    const paneles = new Map([...raiz.querySelectorAll('[data-panel]')].map((p) => [p.dataset.panel, p]));
    const detalle = raiz.querySelector('[data-detalle]');

    const mostrar = (slug, { foco = false, historial = true } = {}) => {
        if (!paneles.has(slug)) return false;
        botones.forEach((b) => b.setAttribute('aria-current', String(b.dataset.proyecto === slug)));
        paneles.forEach((panel, clave) => { panel.hidden = clave !== slug; });
        detalle?.scrollTo({ top: 0 });
        if (historial) history.replaceState(null, '', `#${slug}`);
        if (foco) botones.find((b) => b.dataset.proyecto === slug)?.focus();
        return true;
    };

    botones.forEach((boton, i) => {
        boton.addEventListener('click', () => mostrar(boton.dataset.proyecto));
        boton.addEventListener('keydown', (e) => {
            const paso = { ArrowDown: 1, ArrowUp: -1 }[e.key];
            if (paso === undefined) return;
            e.preventDefault();
            const destino = botones[(i + paso + botones.length) % botones.length];
            mostrar(destino.dataset.proyecto, { foco: true });
        });
    });

    // Enlace directo: /proyectos#slug abre ese proyecto (y en celular, su acordeon).
    const inicial = decodeURIComponent(location.hash.slice(1));
    if (inicial) {
        mostrar(inicial, { historial: false });
        document.getElementById(`m-${inicial}`)?.setAttribute('open', '');
    }
}
