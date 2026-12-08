@extends('layouts.app')

@use('Illuminate\Support\Str')
@php
    $th = $threats ?? ['total' => 0, 'secretos' => 0, 'top' => [], 'desde' => null];
    $bn = $banned ?? ['total' => 0, 'paises' => 0];
    $hayMetricas = $th['total'] > 0 || $bn['total'] > 0;

    $experiencia = [
        ['2026 — Presente', 'Infraestructura y hosting', 'Independiente', 'Hosting administrado con 2 clientes en producción, sobre una nube privada on-premise con respaldos inmutables.'],
        ['Ene 2025 — Jul 2026', 'Encargado de Área Informática / Tech Lead', 'Energiza SpA', 'Responsable único de 8 servidores en 3 regiones. Lideré la certificación de Vanadio ante la Dirección del Trabajo.'],
        ['Ene 2023 — Ene 2025', 'Desarrollador Full Stack', 'Energiza SpA', 'Aplicaciones Laravel de control de asistencia, APIs REST e integración biométrica en C# .NET.'],
    ];

    $habilidades = [
        'Backend y datos' => ['Laravel', 'PHP', 'APIs REST', 'C# .NET', 'Python', 'MySQL', 'PostgreSQL', 'Redis'],
        'Frontend' => ['JavaScript', 'Tailwind CSS', 'Alpine.js', 'React', 'Vite', 'PWA'],
        'Infraestructura y cloud' => ['Linux', 'Docker', 'Nginx', 'Proxmox VE', 'WireGuard', 'AWS', 'Terraform'],
        'Seguridad y CI/CD' => ['GitHub Actions', 'gitleaks', 'SCA', 'OWASP ZAP', 'Trivy', 'OpenVAS', 'Hardening'],
        'IA aplicada' => ['Claude Code', 'Codex', 'Orquestación de agentes', 'APIs de LLM', 'Whisper'],
    ];
@endphp

@section('content')

{{-- ============================ PORTADA ============================ --}}
<section class="max-w-7xl mx-auto px-6 lg:px-8 pt-8 md:pt-14 pb-12">
    <div class="grid {{ $hayMetricas ? 'lg:grid-cols-[minmax(0,1fr)_25rem]' : '' }} gap-10 lg:gap-14 items-center">

        <div>
            <p class="inline-flex items-center gap-2.5 px-3 py-1.5 mb-7 bg-cyan-500/10 border border-cyan-500/25 rounded-sm text-[13px] text-cyan-200">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-400"></span>
                </span>
                Disponible para trabajar · Remoto desde Temuco, Chile
            </p>

            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tight text-white leading-[1.05]">
                José Alvarado Mazzei
            </h1>
            <p class="mt-3 text-xl md:text-2xl font-semibold text-cyan-400">
                Full Stack Developer & DevSecOps Engineer
            </p>

            <p class="mt-6 max-w-2xl text-base md:text-lg text-slate-300 leading-relaxed">
                Más de 3 años desarrollando y operando aplicaciones en producción con
                <span class="text-white">Laravel/PHP</span>. Integro la seguridad en todo el ciclo, del código al
                despliegue, y hoy opero mi propia infraestructura: hosting con clientes en producción y una nube privada
                on-premise con respaldos inmutables. También diseño flujos de desarrollo con agentes de IA, con permisos
                mínimos y aprobación humana.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <x-cv-descarga origen="inicio" />
                <a href="{{ url('/proyectos') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 border border-white/15 text-slate-200 font-medium text-sm uppercase tracking-[0.14em] rounded-sm hover:border-white/40 transition-all">
                    Ver proyectos
                </a>
                <a href="#contacto" data-umami-event="contacto_click" data-umami-event-origen="inicio"
                   class="inline-flex items-center gap-2 px-5 py-3 text-slate-300 font-medium text-sm uppercase tracking-[0.14em] hover:text-cyan-300 transition-colors">
                    Contactar →
                </a>
            </div>

            <dl class="mt-10 pt-6 border-t border-white/10 grid sm:grid-cols-3 gap-x-8 gap-y-4">
                <div>
                    <dt class="text-xs uppercase tracking-[0.16em] text-slate-500">Experiencia</dt>
                    <dd class="mt-1 text-slate-200">3+ años en producción</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-[0.16em] text-slate-500">Stack principal</dt>
                    <dd class="mt-1 text-slate-200">Laravel · Linux · Docker · AWS</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-[0.16em] text-slate-500">Formación</dt>
                    <dd class="mt-1 text-slate-200">Ing. en Ciberseguridad (en curso)</dd>
                </div>
            </dl>
        </div>

        {{-- Seguridad en vivo: lo que intentan contra este sitio (datos propios, acumulados) --}}
        @if ($hayMetricas)
            <aside id="seguridad" class="scroll-mt-24 relative overflow-hidden p-6 md:p-7 bg-slate-900/50 border border-white/10 rounded-lg">
                <div class="absolute -top-20 -right-20 w-56 h-56 bg-red-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
                <div class="relative">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                        <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-100">Seguridad en vivo</h2>
                        <button type="button" data-refresh="metricas" title="Actualizar"
                                class="ml-auto p-1.5 text-slate-400 hover:text-cyan-300 transition-colors disabled:opacity-50">
                            <svg data-refresh-icon class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                            <span class="sr-only">Actualizar métricas</span>
                        </button>
                    </div>
                    <p class="mt-1 text-sm text-slate-400">
                        Ataques contra este sitio, todos rechazados{{ $th['desde'] ? ' desde el '.$th['desde'] : '' }}.
                    </p>

                    <dl class="mt-6 grid grid-cols-2 gap-x-6 gap-y-5">
                        @foreach ([
                            ['total', $th['total'], 'sondeos maliciosos'],
                            ['secretos', $th['secretos'], 'intentos de robar secretos'],
                            ['baneos', $bn['total'], 'IPs bloqueadas por fuerza bruta'],
                            ['paises', $bn['paises'], 'países de origen'],
                        ] as [$clave, $valor, $texto])
                            @continue($valor <= 0)
                            <div>
                                <dd data-metrica="{{ $clave }}" class="font-mono text-2xl md:text-3xl font-bold tracking-tight {{ $clave === 'paises' ? 'text-slate-100' : 'text-red-300' }}">{{ number_format($valor, 0, ',', '.') }}</dd>
                                <dt class="mt-1 text-[13px] leading-snug text-slate-400">{{ $texto }}</dt>
                            </div>
                        @endforeach
                    </dl>

                    @if (! empty($th['top']))
                        <div class="mt-6 pt-4 border-t border-white/10">
                            <p class="text-xs text-slate-500 mb-2">Lo que más buscan</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($th['top'] as $probe)
                                    <span class="font-mono text-xs px-2 py-1 rounded bg-black/30 border border-white/10 text-slate-300">
                                        {{ $probe['pattern'] }} <span class="text-slate-500">×{{ number_format($probe['hits'], 0, ',', '.') }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <p class="mt-5 text-xs text-slate-500 leading-relaxed">
                        <span data-metrica-sello>Dato en vivo</span> · Ningún acceso comprometido. Defensa: proxy inverso,
                        middleware propio y fail2ban.
                    </p>
                </div>
            </aside>
        @endif
    </div>
</section>

{{-- ============================ EXPERIENCIA ============================ --}}
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-10">
    <div class="flex items-baseline justify-between gap-4 pb-3 mb-6 border-b border-white/10">
        <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200">Experiencia</h2>
        <a href="{{ url('/sobre-mi') }}" class="text-sm text-cyan-400 hover:text-cyan-300 transition-colors">Trayectoria completa →</a>
    </div>
    <ol class="grid md:grid-cols-3 gap-6">
        @foreach ($experiencia as [$fechas, $cargo, $lugar, $resumen])
            <li class="relative pl-5 border-l {{ $loop->first ? 'border-cyan-500/60' : 'border-white/10' }}">
                <p class="font-mono text-xs text-slate-500">{{ $fechas }}</p>
                <h3 class="mt-1.5 text-base font-semibold text-white leading-snug">{{ $cargo }}</h3>
                <p class="text-sm text-cyan-400/90">{{ $lugar }}</p>
                <p class="mt-2 text-sm text-slate-400 leading-relaxed">{{ $resumen }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- ============================ PROYECTOS DESTACADOS ============================ --}}
@if ($destacados->isNotEmpty())
    <section class="max-w-7xl mx-auto px-6 lg:px-8 py-10">
        <div class="flex items-baseline justify-between gap-4 pb-3 mb-6 border-b border-white/10">
            <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200">Proyectos destacados</h2>
            <a href="{{ url('/proyectos') }}" class="text-sm text-cyan-400 hover:text-cyan-300 transition-colors">Ver los {{ $totalProyectos }} proyectos →</a>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            @foreach ($destacados as $slug => $p)
                <a href="{{ url('/proyectos') }}#{{ $slug }}"
                   class="group flex flex-col p-5 border border-white/10 rounded-lg bg-slate-900/30 hover:border-cyan-500/40 hover:bg-slate-900/60 transition-colors">
                    <p class="text-xs uppercase tracking-[0.14em] text-cyan-400/80">{{ $p->category }}</p>
                    <h3 class="mt-1.5 text-lg font-semibold text-white">{{ $p->title }}</h3>
                    <p class="mt-2 text-sm text-slate-400 leading-relaxed line-clamp-3">{{ Str::of($p->description)->before('. ')->finish('.') }}</p>
                    <div class="mt-4 flex flex-wrap items-center gap-1.5">
                        @foreach (collect($p->stack)->take(4) as $tech)
                            <span class="font-mono text-[11px] px-2 py-0.5 border border-white/10 rounded text-slate-400">{{ $tech }}</span>
                        @endforeach
                        <span class="ml-auto text-sm text-cyan-400 opacity-70 group-hover:opacity-100 transition-opacity">Ver detalle →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- ============================ HABILIDADES ============================ --}}
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-10">
    <div class="flex items-baseline justify-between gap-4 pb-3 mb-6 border-b border-white/10">
        <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200">Habilidades principales</h2>
        <a href="{{ url('/sobre-mi') }}#habilidades" class="text-sm text-cyan-400 hover:text-cyan-300 transition-colors">Detalle →</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-6">
        @foreach ($habilidades as $grupo => $items)
            <div>
                <h3 class="text-sm font-medium text-slate-300 mb-3">{{ $grupo }}</h3>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($items as $item)
                        <span class="text-[13px] px-2.5 py-1 rounded bg-white/[0.04] border border-white/10 text-slate-300">{{ $item }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ============================ CONTACTO ============================ --}}
<section id="contacto" class="scroll-mt-20 max-w-7xl mx-auto px-6 lg:px-8 py-10">
    <div class="grid lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] gap-8 lg:gap-14 items-start">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Hablemos</h2>
            <p class="mt-4 text-slate-300 leading-relaxed">
                Busco roles en <span class="text-white">Full Stack (Laravel/PHP)</span>,
                <span class="text-white">DevOps/DevSecOps</span> o <span class="text-white">backend</span>:
                en Chile, para LATAM o como contractor internacional.
            </p>
            <ul class="mt-6 space-y-3 text-slate-300">
                <li>
                    <a href="#" data-mail-user="jose" data-mail-domain="alvaradomazzei.cl" data-umami-event="email_contacto" class="hover:text-cyan-300 transition-colors">
                        <span class="text-slate-500 mr-2">Correo</span><span data-mail-text>se muestra al cargar</span>
                    </a>
                </li>
                <li>
                    <a href="https://linkedin.com/in/josealvaradomazzeies" target="_blank" rel="noopener noreferrer" data-umami-event="linkedin_contacto" class="hover:text-cyan-300 transition-colors">
                        <span class="text-slate-500 mr-2">LinkedIn</span>josealvaradomazzeies
                    </a>
                </li>
                <li>
                    <a href="https://github.com/c0hete" target="_blank" rel="noopener noreferrer" data-umami-event="github_contacto" class="hover:text-cyan-300 transition-colors">
                        <span class="text-slate-500 mr-2">GitHub</span>c0hete
                    </a>
                </li>
            </ul>
        </div>

        <x-contact-form />
    </div>
</section>

@endsection
