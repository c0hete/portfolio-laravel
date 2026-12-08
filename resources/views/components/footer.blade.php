{{-- Pie de página mínimo: los datos de contacto que busca un reclutador, en una línea.
     En celular deja espacio abajo para la barra de navegación fija. --}}
<footer class="mt-16 border-t border-white/5 bg-[#010309]">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-8 pb-28 md:pb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-5 text-sm">
        <p class="text-slate-500">© {{ date('Y') }} José Alvarado Mazzei · Temuco, Chile</p>

        <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
            {{-- Email ofuscado: las partes van separadas en data-*, JS arma el
                 mailto al cargar. Un bot que lee el HTML crudo no ve el correo junto. --}}
            <a href="#" data-mail-user="jose" data-mail-domain="alvaradomazzei.cl" data-umami-event="email_footer" class="text-slate-400 hover:text-cyan-400 transition-colors">
                <span data-mail-text>Correo</span>
            </a>
            <a href="https://github.com/c0hete" target="_blank" rel="noopener noreferrer" data-umami-event="github_footer" class="text-slate-400 hover:text-cyan-400 transition-colors">GitHub</a>
            <a href="https://linkedin.com/in/josealvaradomazzeies" target="_blank" rel="noopener noreferrer" data-umami-event="linkedin_footer" class="text-slate-400 hover:text-cyan-400 transition-colors">LinkedIn</a>
            <x-cv-descarga variante="texto" origen="footer" />
        </div>
    </div>
</footer>
