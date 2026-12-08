// Formulario de contacto: evita el doble envío y avisa que se está enviando.
// Vanilla JS, sin dependencias (CSP script-src 'self' via el bundle de Vite).

const form = document.getElementById('contact-form');

if (form) {
    form.addEventListener('submit', () => {
        const boton = form.querySelector('[data-enviar]');
        if (!boton) return;
        boton.disabled = true;
        boton.textContent = 'Enviando…';
    });
}
