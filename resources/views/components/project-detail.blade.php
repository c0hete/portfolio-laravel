@props(['project', 'compact' => false])

{{--
    Detalle de un proyecto. Lo usan el panel derecho de /proyectos (escritorio) y el acordeon
    (celular, compact=true: el titulo ya va en el <summary>, aca no se repite).
--}}
@php
    $esRepo = $project->url && str_contains($project->url, 'github.com');
@endphp

<div {{ $attributes }}>
    {{-- Cabecera: logo o rotulo + area y estado --}}
    <div class="flex flex-wrap items-start justify-between gap-4 {{ $compact ? 'mb-5' : 'mb-8' }}">
        @if($project->logo)
            <img src="{{ asset($project->logo) }}" alt="{{ $project->title }} logo" loading="lazy"
                 class="{{ $compact ? 'h-9' : 'h-12 xl:h-14' }} w-auto max-w-[16rem] object-contain object-left">
        @elseif($project->codename)
            <span class="{{ $compact ? 'h-9' : 'h-11' }} inline-flex items-center px-3 border border-cyan-500/15 bg-cyan-500/3 font-mono text-[11px] md:text-xs tracking-wider text-cyan-400/80 whitespace-nowrap">
                <span class="text-cyan-500/40 mr-1">&gt;</span>{{ $project->codename }}
            </span>
        @endif

        <div class="flex flex-col items-start sm:items-end gap-2">
            <span class="font-mono text-[10px] md:text-[11px] px-3 py-1 bg-cyan-500/5 text-cyan-400 border border-cyan-500/20 uppercase tracking-[0.2em] rounded-sm">
                {{ $project->category }}
            </span>
            <span class="flex items-center gap-2 font-mono text-[10px] text-slate-500 uppercase tracking-widest">
                <span class="relative flex h-2 w-2">
                    @if($project->is_active)
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-500"></span>
                    @else
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-slate-600"></span>
                    @endif
                </span>
                {{ $project->status_label }}
            </span>
        </div>
    </div>

    {{-- Titulo y rol --}}
    <div class="{{ $compact ? 'mb-4' : 'mb-6' }}">
        @unless($compact)
            <h2 class="text-3xl xl:text-4xl font-bold text-slate-100 tracking-tight">{{ $project->title }}</h2>
        @endunless
        <p class="{{ $compact ? '' : 'mt-3' }} font-mono text-[10px] md:text-[11px] text-slate-500 uppercase tracking-widest flex items-center gap-2 border-b border-white/5 pb-4">
            <span class="text-cyan-500/40">ROLE::</span>
            <span class="text-slate-300 font-medium">{{ $project->role }}</span>
        </p>
    </div>

    {{-- Descripcion --}}
    <p class="text-slate-400 {{ $compact ? 'text-sm' : 'text-base xl:text-[1.05rem]' }} leading-relaxed font-light max-w-3xl">
        {{ $project->description }}
    </p>

    {{-- Stack + enlace --}}
    <div class="{{ $compact ? 'mt-5' : 'mt-8' }} flex flex-wrap items-center gap-2">
        @foreach($project->stack as $tech)
            <span class="font-mono text-[11px] md:text-xs px-2.5 py-1 border border-white/5 bg-white/[0.02] text-slate-400 whitespace-nowrap">
                {{ strtolower($tech) }}
            </span>
        @endforeach
    </div>

    @if($project->url)
        <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer"
           class="{{ $compact ? 'mt-5' : 'mt-8' }} inline-flex items-center gap-2 px-4 py-2 border border-cyan-500/30 text-cyan-400 font-mono text-[11px] uppercase tracking-widest hover:bg-cyan-500/10 transition-colors"
           @if(str_contains($project->url, 'github.com')) data-umami-event="proyecto-github" @endif>
            {{ $esRepo ? 'Ver repositorio' : 'Abrir sitio' }}
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"></path>
            </svg>
        </a>
    @endif
</div>
