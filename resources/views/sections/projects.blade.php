@extends('layouts.app')

@section('title', 'Proyectos — José Alvarado Mazzei')
@section('description', 'Trayectoria profesional e infraestructura propia: control de asistencia biométrico (Vanadio), videoconferencia (BigBlueButton), LMS (Moodle), nube privada on-premise con Proxmox y OPNsense, respaldos inmutables, hosting administrado y DevSecOps en AWS con Terraform.')

@use('Illuminate\Support\Str')
@php
    // Grupos del indice, en orden. La nota se muestra bajo el nombre del grupo.
    $secciones = [
        'profesional' => ['Trayectoria profesional', 'Energiza · Sustantiva · 2023–2026'],
        'infraestructura' => ['Infraestructura propia', 'En operación'],
        'software' => ['Software & estudio', null],
        'academico' => ['Académico', 'INACAP · Ingeniería en Ciberseguridad'],
    ];
    $grupos = $projects->groupBy('section');
    $slug = fn ($p) => Str::slug($p->title);
    $total = $projects->count();
    $posicion = $projects->values()->mapWithKeys(fn ($p, $i) => [$p->id => $i + 1]);
@endphp

@section('content')
<section class="max-w-7xl mx-auto px-6 pt-4 pb-12 lg:pb-8">

    <header class="mb-6 border-l-2 border-cyan-500/30 pl-6">
        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
            Sistemas & <span class="text-cyan-400">Proyectos</span>
        </h1>
        <p class="text-slate-500 max-w-3xl leading-relaxed font-light text-sm md:text-base">
            Del desarrollo de software al despliegue seguro en producción: trabajo profesional, infraestructura
            propia en operación y proyectos de estudio.
        </p>
    </header>

    @if($total === 0)
        <div class="py-20 border border-dashed border-white/5 flex items-center justify-center">
            <span class="font-mono text-[10px] text-slate-600 uppercase tracking-[0.3em]">Sin proyectos publicados</span>
        </div>
    @else
        {{-- ===== Escritorio: indice + detalle, todo en una pantalla ===== --}}
        <div class="hidden lg:grid grid-cols-[20rem_minmax(0,1fr)] xl:grid-cols-[22rem_minmax(0,1fr)] gap-8 h-[calc(100vh-15.5rem)] min-h-[30rem] max-h-[52rem]"
             data-proyectos>

            <nav aria-label="Índice de proyectos" class="barra-fina overflow-y-auto pr-3 -mr-3 border-r border-white/5">
                @foreach($secciones as $clave => [$nombre, $nota])
                    @continue(! $grupos->has($clave))
                    <div class="mb-5 [@media(max-height:820px)]:mb-4 last:mb-0">
                        <p class="font-mono text-[10px] uppercase tracking-[0.25em] text-cyan-500/70">{{ $nombre }}</p>
                        @if($nota)
                            <p class="font-mono text-[10px] text-slate-600 mt-1 [@media(max-height:820px)]:hidden">{{ $nota }}</p>
                        @endif
                        <ul class="mt-2 space-y-px">
                            @foreach($grupos[$clave] as $p)
                                @php($primero = $p->is($projects->first()))
                                <li>
                                    <button type="button"
                                            data-proyecto="{{ $slug($p) }}"
                                            aria-controls="proyecto-{{ $slug($p) }}"
                                            aria-current="{{ $primero ? 'true' : 'false' }}"
                                            class="w-full text-left flex items-center justify-between gap-3 pl-3 pr-2 py-1.5 [@media(max-height:820px)]:py-1 border-l-2 border-transparent text-sm text-slate-400 hover:text-slate-100 hover:bg-white/[0.03] focus-visible:outline focus-visible:outline-1 focus-visible:outline-cyan-500/50 aria-[current=true]:border-cyan-400 aria-[current=true]:bg-cyan-500/[0.06] aria-[current=true]:text-white transition-colors">
                                        <span class="truncate">{{ $p->title }}</span>
                                        <span class="shrink-0 h-1.5 w-1.5 rounded-full {{ $p->is_active ? 'bg-cyan-500' : 'bg-slate-700' }}" aria-hidden="true"></span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="barra-fina relative overflow-y-auto overflow-x-hidden border border-white/5 bg-[#030712]/50 p-8 xl:p-10" data-detalle>
                <div class="absolute -right-px -top-px w-40 h-40 bg-cyan-500/5 blur-3xl pointer-events-none" aria-hidden="true"></div>
                @foreach($projects as $p)
                    <article id="proyecto-{{ $slug($p) }}" data-panel="{{ $slug($p) }}" aria-label="{{ $p->title }}"
                             class="relative" @unless($p->is($projects->first())) hidden @endunless>
                        <p class="font-mono text-[10px] text-slate-700 tracking-widest mb-6">
                            {{ str_pad($posicion[$p->id], 2, '0', STR_PAD_LEFT) }} / {{ str_pad($total, 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <x-project-detail :project="$p" />
                    </article>
                @endforeach
            </div>
        </div>

        {{-- ===== Celular y tablet: acordeon nativo (funciona sin JavaScript) ===== --}}
        <div class="lg:hidden space-y-10">
            @foreach($secciones as $clave => [$nombre, $nota])
                @continue(! $grupos->has($clave))
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.25em] text-cyan-500/70">{{ $nombre }}</p>
                    @if($nota)
                        <p class="font-mono text-[10px] text-slate-600 mt-1">{{ $nota }}</p>
                    @endif
                    <div class="mt-3 border-y border-white/5 divide-y divide-white/5">
                        @foreach($grupos[$clave] as $p)
                            <details id="m-{{ $slug($p) }}" class="group">
                                <summary class="flex items-center justify-between gap-4 py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                                    <span class="flex items-center gap-3 min-w-0">
                                        <span class="shrink-0 h-1.5 w-1.5 rounded-full {{ $p->is_active ? 'bg-cyan-500' : 'bg-slate-700' }}" aria-hidden="true"></span>
                                        <span class="text-base font-semibold text-slate-200 truncate">{{ $p->title }}</span>
                                    </span>
                                    <svg class="shrink-0 w-4 h-4 text-slate-500 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                    </svg>
                                </summary>
                                <x-project-detail :project="$p" compact class="pb-6 pl-[1.125rem]" />
                            </details>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</section>
@endsection
