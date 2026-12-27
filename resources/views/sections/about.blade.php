@extends('layouts.app')

@section('title', 'Trayectoria — José Alvarado Mazzei')
@section('description', 'Trayectoria de José Alvarado Mazzei, Full Stack Developer & DevSecOps Engineer: experiencia en Laravel/PHP, infraestructura Linux, cloud y seguridad integrada; habilidades, educación y certificaciones.')

@php
    // Mantener alineado con el CV (resources/cv/cv.html).
    $experiencia = [
        [
            'cargo' => 'Administrador de infraestructura y hosting',
            'lugar' => 'Independiente · Remoto',
            'fechas' => 'Jul 2026 — Presente',
            'actual' => true,
            'logros' => [
                'Hosting administrado para sitios Laravel: <b>2 clientes en producción</b>, cada uno aislado con su propia aplicación y base de datos.',
                'Infraestructura como código (IaC): aprovisionamiento idempotente que levanta un servidor nuevo desde cero y se puede reaplicar sobre producción sin efectos secundarios.',
                'Nube privada on-premise en Proxmox VE con firewall OPNsense (denegación por defecto), redes segmentadas y VPN en malla con WireGuard; un VPS de borde publica los servicios por un túnel cifrado.',
                'Plataforma de correo autoalojada (Mailcow), migrada a la nube privada con ventana de corte planificada y plan de rollback.',
                'Respaldos inmutables con restic y réplica a Backblaze B2 bajo bloqueo de objetos; <b>restauración probada</b> desde disco local y desde la nube.',
                'Monitoreo con Prometheus y Grafana, y un agente propio en Python que revisa la flota, clasifica hallazgos con un modelo de lenguaje y alerta por Telegram.',
                'Gestión de incidentes: detecté y contuve un abuso de envío de spam desde una credencial SMTP robada y un formulario de contacto usado como relé, rastreándolo en los logs de Postfix.',
            ],
        ],
        [
            'cargo' => 'Encargado de Área Informática',
            'lugar' => 'Energiza SpA · Remoto',
            'fechas' => 'Ene 2025 — Jul 2026',
            'actual' => false,
            'logros' => [
                'Responsable único de la infraestructura y la continuidad operativa: <b>8 VPS en 3 regiones</b> (~40 vCPU, ~106 GB RAM, ~3.4 TB) y ~1.25 TB en Object Storage.',
                'Lideré la certificación del sistema Vanadio ante la <b>Dirección del Trabajo</b> (Resolución 38 Exenta): integridad criptográfica, transmisión segura y disponibilidad.',
                'Análisis de vulnerabilidades con OpenVAS/Greenbone en producción: <b>0 hallazgos abiertos (de Critical a Low)</b> en el host principal, con los falsos positivos justificados.',
                'Operación de las plataformas de la empresa: Vanadio, videoconferencia BigBlueButton y aula virtual Moodle.',
                'AWS: gestión de IAM (cuentas para usuarios externos de pentesting) y control de presupuestos y costos.',
                'Migración de hosting compartido a VPS: 178 buzones de correo, 2 plataformas Moodle (de 3.11 a 5.0) y DNS autoritativo propio.',
                'Hardening del SDLC (HSTS/CSP, secretos fuera del código, RBAC, fail2ban) y respaldos en 3 capas con cifrado GPG AES-256.',
            ],
        ],
        [
            'cargo' => 'Desarrollador Full Stack',
            'lugar' => 'Energiza SpA · Remoto',
            'fechas' => 'Ene 2023 — Ene 2025',
            'actual' => false,
            'logros' => [
                'Aplicaciones empresariales en Laravel para control de asistencia, permisos, delegación de roles y reportería, con dashboards multi-empresa.',
                'ERP de farmacias en Laravel: ventas con carrito de compra, inventario por lote y vencimientos, recetas médicas, proveedores y sucursales, con facturación electrónica para emitir documentos tributarios al SII.',
                'APIs REST para sincronizar dispositivos biométricos con las bases de datos de la empresa.',
                'Integración de lectores de huella HID DigitalPersona mediante el SDK del fabricante y una API puente en <b>C# .NET 8</b>.',
            ],
        ],
    ];

    $habilidades = [
        'Backend y APIs' => ['Laravel 10–13', 'PHP 8.2–8.4', 'APIs REST', 'Sanctum', 'Spatie RBAC', 'C# .NET 8', 'Python', 'Node.js'],
        'Frontend' => ['JavaScript', 'TypeScript', 'HTML5', 'CSS3', 'Tailwind CSS', 'Alpine.js', 'React (Inertia)', 'Blade', 'Vite', 'PWA'],
        'Bases de datos' => ['MySQL 8 (replicación)', 'PostgreSQL', 'MariaDB', 'Redis', 'SQLite'],
        'Infraestructura' => ['Ubuntu', 'Debian', 'Bash', 'Docker / Compose', 'Nginx', 'Proxmox VE', 'OPNsense', 'WireGuard', 'systemd'],
        'Cloud' => ['AWS (VPC, EC2, RDS, WAF, KMS)', 'Terraform', 'Backblaze B2'],
        'Seguridad' => ['OpenVAS / Greenbone', 'OWASP ZAP', 'Trivy', 'gitleaks', 'SCA', 'Hardening', 'fail2ban', 'GPG / age', 'STRIDE'],
        'CI/CD' => ['GitHub Actions', 'Git Flow', 'PHPUnit', 'Deploy con Docker', 'Scrum'],
        'IA aplicada' => ['Claude Code', 'Codex', 'APIs de LLM (MiniMax)', 'LLM locales (llama.cpp)', 'Orquestación multi-agente', 'Agentes con permisos mínimos', 'Clasificación con LLM', 'faster-whisper'],
        'Observabilidad' => ['Prometheus', 'Grafana', 'Uptime Kuma', 'Vector', 'Superset'],
    ];

    $certificaciones = [
        ['Claude Code in Action', 'Anthropic · 2025'],
        ['AI Fluency: Framework & Foundations', 'Anthropic · 2025'],
        ['Infraestructura TI Segura (144 h)', 'INACAP · 2026'],
        ['Desarrollador Full Stack (144 h)', 'INACAP · 2026'],
        ['Desarrollo de Aplicaciones Iniciales (162 h)', 'INACAP · 2026'],
    ];
@endphp

@section('content')
<section class="max-w-7xl mx-auto px-6 lg:px-8 pt-8 md:pt-12 pb-6">

    <header class="max-w-3xl">
        <h1 class="text-3xl md:text-5xl font-bold text-white tracking-tight">Trayectoria</h1>
        <p class="mt-4 text-base md:text-lg text-slate-300 leading-relaxed">
            Más de 3 años construyendo y operando aplicaciones en producción. Empecé como desarrollador Full Stack,
            pasé a ser el responsable de toda la infraestructura de la empresa y hoy opero la mía propia, con la
            seguridad integrada en cada etapa.
        </p>
        <div class="mt-6 flex flex-wrap items-center gap-3">
            <x-cv-descarga origen="trayectoria" />
            <a href="{{ url('/#contacto') }}" data-umami-event="contacto_click" data-umami-event-origen="trayectoria"
               class="inline-flex items-center px-5 py-2.5 border border-white/15 text-slate-200 font-medium text-sm uppercase tracking-[0.14em] rounded-sm hover:border-white/40 transition-all">
                Contactar
            </a>
        </div>
    </header>

    <div class="mt-12 grid lg:grid-cols-[minmax(0,1fr)_22rem] xl:grid-cols-[minmax(0,1fr)_24rem] gap-10 lg:gap-14 items-start">

        {{-- ==================== Experiencia ==================== --}}
        <div>
            <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200 pb-3 mb-8 border-b border-white/10">Experiencia</h2>
            <ol class="space-y-10">
                @foreach ($experiencia as $e)
                    <li class="relative pl-7 border-l border-white/10">
                        <span class="absolute -left-[5px] top-2 h-2.5 w-2.5 rounded-full {{ $e['actual'] ? 'bg-cyan-400 ring-4 ring-cyan-500/15' : 'bg-slate-600 ring-4 ring-white/5' }}"></span>
                        <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-1">
                            <h3 class="text-lg md:text-xl font-semibold text-white">{{ $e['cargo'] }}</h3>
                            <span class="font-mono text-xs text-slate-400 whitespace-nowrap">{{ $e['fechas'] }}</span>
                        </div>
                        <p class="mt-0.5 text-sm text-cyan-400/90">{{ $e['lugar'] }}</p>
                        <ul class="mt-4 space-y-2.5 text-[15px] text-slate-300 leading-relaxed list-disc pl-4 marker:text-slate-600 [&_b]:font-medium [&_b]:text-white">
                            @foreach ($e['logros'] as $logro)
                                <li>{!! $logro !!}</li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- ==================== Lateral: habilidades, educación, certificaciones ==================== --}}
        <aside class="space-y-10">
            <div id="habilidades" class="scroll-mt-24">
                <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200 pb-3 mb-5 border-b border-white/10">Habilidades</h2>
                <div class="space-y-4">
                    @foreach ($habilidades as $grupo => $items)
                        <div>
                            <h3 class="text-xs uppercase tracking-[0.14em] text-slate-500 mb-2">{{ $grupo }}</h3>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($items as $item)
                                    <span class="text-[13px] px-2 py-0.5 rounded bg-white/[0.04] border border-white/10 text-slate-300">{{ $item }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200 pb-3 mb-5 border-b border-white/10">Educación</h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-white">Ingeniería en Ciberseguridad</h3>
                        <p class="text-sm text-slate-400">INACAP · en curso</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white">Técnico de Nivel Superior Analista Programador</h3>
                        <p class="text-sm text-slate-400">INACAP · titulado en enero de 2026 · ranking 4° de 71, nota 6.4/7.0</p>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200 pb-3 mb-5 border-b border-white/10">Certificaciones</h2>
                <ul class="space-y-3">
                    @foreach ($certificaciones as [$cert, $emisor])
                        <li>
                            <p class="text-sm font-medium text-slate-200 leading-snug">{{ $cert }}</p>
                            <p class="text-xs text-slate-500">{{ $emisor }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-200 pb-3 mb-5 border-b border-white/10">Idiomas</h2>
                <p class="text-sm text-slate-300">Español nativo</p>
                <p class="text-sm text-slate-300">Inglés: EF SET C2 (2022, lectura y comprensión auditiva); conversación intermedia</p>
            </div>
        </aside>
    </div>
</section>
@endsection
