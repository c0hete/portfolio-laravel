@php
    // Enlaces principales (escritorio y barra inferior del celular).
    $enlaces = [
        ['Inicio', url('/'), request()->is('/'), 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ['Trayectoria', url('/sobre-mi'), request()->is('sobre-mi*'), 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0'],
        ['Proyectos', url('/proyectos'), request()->is('proyectos*'), 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
        ['Contacto', url('/#contacto'), false, 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75'],
    ];
@endphp

<nav class="border-b border-white/5 bg-[#020617]/85 backdrop-blur-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center gap-4">

        {{-- Identidad: logo + nombre (visible en todos los tamaños) --}}
        <a href="/" class="group flex items-center gap-3 min-w-0">
            <img src="{{ asset('assets/img/am-correo.png') }}" alt=""
                 class="h-8 md:h-9 w-auto shrink-0 animate-neon-pulse transition-all duration-300 group-hover:brightness-125">
            <span class="flex flex-col leading-tight min-w-0">
                <span class="text-slate-100 font-semibold text-sm">José Alvarado Mazzei</span>
                <span class="hidden sm:block font-mono text-[10px] text-cyan-400/80 uppercase tracking-[0.18em] truncate">Full Stack · DevSecOps</span>
            </span>
        </a>

        {{-- Escritorio --}}
        <div class="hidden md:flex items-center gap-7 text-[12px] font-medium uppercase tracking-[0.14em]">
            @foreach (array_slice($enlaces, 1) as [$texto, $href, $activo])
                <a href="{{ $href }}" @if($activo) aria-current="page" @endif
                   class="transition-colors {{ $activo ? 'text-cyan-400' : 'text-slate-300 hover:text-cyan-400' }}">{{ $texto }}</a>
            @endforeach

            <span class="h-4 w-px bg-white/10"></span>
            <a href="https://github.com/c0hete" target="_blank" rel="noopener noreferrer" aria-label="GitHub" data-umami-event="github_nav" class="text-slate-400 hover:text-cyan-400 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.305-5.467-1.334-5.467-5.931 0-1.31.465-2.38 1.235-3.221-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.841 1.23 1.911 1.23 3.221 0 4.609-2.807 5.624-5.479 5.921.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
            </a>
            <a href="https://linkedin.com/in/josealvaradomazzeies" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" data-umami-event="linkedin_nav" class="text-slate-400 hover:text-cyan-400 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>

            <x-cv-descarga variante="nav" origen="nav" />
        </div>

        {{-- Celular: CV siempre a mano (ES / EN) --}}
        <x-cv-descarga variante="movil" origen="nav-movil" class="md:hidden shrink-0" />
    </div>
</nav>

{{-- Barra inferior en celular --}}
<div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-[#020617]/95 backdrop-blur-lg border-t border-white/10 px-2 pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] grid grid-cols-4 shadow-[0_-10px_25px_rgba(0,0,0,0.5)]">
    @foreach ($enlaces as [$texto, $href, $activo, $icono])
        <a href="{{ $href }}" @if($activo) aria-current="page" @endif
           class="flex flex-col items-center gap-1 py-1 {{ $activo ? 'text-cyan-400' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icono }}"/></svg>
            <span class="text-[11px] font-medium">{{ $texto }}</span>
        </a>
    @endforeach
</div>
