// Botón "actualizar" de las métricas de seguridad del inicio (#seguridad).
// Trae el dato fresco de los endpoints JSON propios (CSP connect-src 'self'),
// saltando el cache del servidor, y actualiza los números sin recargar.
// Sin polling: el dato llega al cargar la página; el botón es para quien quiera verlo moverse.

const formato = (n) => new Intl.NumberFormat('es-CL').format(n ?? 0);

const pintar = (clave, valor) => {
    const el = document.querySelector(`[data-metrica="${clave}"]`);
    if (el && typeof valor !== 'undefined') el.textContent = formato(valor);
};

async function leer(url) {
    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return res.json();
}

async function actualizar(boton) {
    const icono = boton.querySelector('[data-refresh-icon]');
    boton.disabled = true;
    icono?.classList.add('animate-spin');
    try {
        const [ataques, baneos] = await Promise.all([
            leer('/api/telemetria/ataques'),
            leer('/api/telemetria/baneos'),
        ]);
        pintar('total', ataques.total);
        pintar('secretos', ataques.secretos);
        pintar('baneos', baneos.total);
        pintar('paises', baneos.paises);
        const sello = document.querySelector('[data-metrica-sello]');
        if (sello) sello.textContent = 'Actualizado recién';
    } catch {
        // Silencioso: si falla (p. ej. 429 por rate limit), siguen los números cargados.
    } finally {
        boton.disabled = false;
        icono?.classList.remove('animate-spin');
    }
}

document.addEventListener('click', (e) => {
    const boton = e.target.closest('[data-refresh="metricas"]');
    if (!boton) return;
    e.preventDefault();
    actualizar(boton);
});
