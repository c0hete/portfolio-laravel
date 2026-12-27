<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Fuente de verdad del contenido de /proyectos.
 *
 * La tabla `projects` es solo contenido (no hay panel de administracion): este seeder la
 * reemplaza entera dentro de una transaccion, asi que es idempotente y el deploy lo corre
 * en staging y en produccion. Para cambiar un proyecto se edita esta lista y se despliega.
 *
 * `section` agrupa el indice de /proyectos y el orden de la lista es el orden en pantalla.
 * Reglas de contenido (sitio publico): nada de IPs, puertos, nombres internos ni datos de
 * clientes; los proyectos grupales se declaran como tales; los trabajos pasados van sin
 * enlace (son sitios que ya no se controlan).
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Project::query()->delete();

            foreach ($this->proyectos() as $orden => $proyecto) {
                Project::create($proyecto + ['sort_order' => ($orden + 1) * 10]);
            }
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function proyectos(): array
    {
        return [
            // ===================== Trayectoria profesional =====================
            [
                'section' => 'profesional',
                'title' => 'Vanadio',
                'category' => 'BIOMETRÍA & ALTA DISPONIBILIDAD',
                'role' => 'Arquitecto de Infraestructura & Dev Lead',
                'description' => 'Arquitectura de misión crítica con replicación Master-Slave distribuida geográficamente (USA - Europa) para garantizar 99.9% de uptime. Control de asistencia bajo Res. 38 de la DT con integridad de registros vía SHA-256 y túneles WireGuard VPN para interconexión segura de nodos.',
                'stack' => ['Laravel 11', 'MySQL (Master-Slave)', 'WireGuard', 'SHA-256', 'Digital Persona SDK'],
                'url' => null,
                'logo' => 'assets/img/vanadio_blanco.png',
                'codename' => null,
                'status_label' => 'en producción',
                'is_active' => true,
            ],
            [
                'section' => 'profesional',
                'title' => 'Meet Energiza (BigBlueButton)',
                'category' => 'COMUNICACIONES & WEBRTC',
                'role' => 'DevOps & Platform Architect',
                'description' => 'Despliegue de infraestructura de videoconferencia de alta escalabilidad. Migración a arquitectura basada en Mediasoup para optimización de recursos SFU, garantizando baja latencia en sesiones masivas y seguridad perimetral mediante Nginx Reverse Proxy.',
                'stack' => ['BigBlueButton', 'Mediasoup (SFU)', 'WebRTC', 'Greenlight', 'Redis'],
                'url' => null,
                'logo' => 'assets/img/bbb_logo.png',
                'codename' => null,
                'status_label' => 'en producción',
                'is_active' => true,
            ],
            [
                'section' => 'profesional',
                'title' => 'Aula Virtual Energiza',
                'category' => 'EDTECH & E-LEARNING (LMS)',
                'role' => 'LMS Architect & SysAdmin',
                'description' => 'Implementación y despliegue de plataforma de aprendizaje basada en Moodle. Configuración de entorno LAMP optimizado para alta concurrencia, gestión de backups automatizados y personalización de rutas de aprendizaje para programas de capacitación técnica y habilidades digitales.',
                'stack' => ['Moodle (LMS)', 'PHP 8.2', 'MySQL', 'Ubuntu Server', 'Apache / Nginx'],
                'url' => null,
                'logo' => 'assets/img/moodle_logo.png',
                'codename' => null,
                'status_label' => 'en producción',
                'is_active' => true,
            ],
            [
                'section' => 'profesional',
                'title' => 'Sustantiva',
                'category' => 'EDTECH & SENCE',
                'role' => 'Frontend Developer & UI Architect',
                'description' => 'Landing page institucional diseñada bajo las bases técnicas de licitación SENCE. Optimización extrema de Core Web Vitals para procesos de postulación masiva y accesibilidad garantizada para usuarios finales de capacitación estatal.',
                'stack' => ['Tailwind CSS', 'Alpine.js', 'Vite', 'SEO Optimization'],
                'url' => null,
                'logo' => 'assets/img/sustantiva_logo.png',
                'codename' => null,
                'status_label' => 'en producción',
                'is_active' => true,
            ],

            // ===================== Infraestructura propia (vigente) =====================
            [
                'section' => 'infraestructura',
                'title' => 'Nube privada on-premise',
                'category' => 'INFRAESTRUCTURA & REDES',
                'role' => 'Arquitecto & SysAdmin',
                'description' => 'Nube privada sobre Proxmox VE en instalaciones propias: cada servicio corre en su propia máquina virtual, en redes aisladas entre sí y con OPNsense como firewall con denegación por defecto. Una malla WireGuard propia une los servidores remotos con esta infraestructura, y un VPS de borde reenvía el tráfico público por un túnel cifrado sin descifrarlo, lo que permite publicar servicios reales sin depender de una IP pública fija.',
                'stack' => ['Proxmox VE', 'OPNsense', 'WireGuard', 'Debian', 'KVM'],
                'url' => null,
                'logo' => null,
                'codename' => 'cloud::proxmox',
                'status_label' => 'en producción',
                'is_active' => true,
            ],
            [
                'section' => 'infraestructura',
                'title' => 'Plataforma de correo autoalojada',
                'category' => 'INFRAESTRUCTURA & SEGURIDAD DE CORREO',
                'role' => 'SysAdmin & Security Engineer',
                'description' => 'Correo de dominio propio sobre Mailcow que administro desde noviembre de 2025: nació en un VPS y en 2026 lo migré a la nube privada on-premise con corte planificado y vuelta atrás preparada. Entra y sale por el VPS de borde, que aporta una IP fija con buena reputación. Rspamd y ClamAV filtran el correo entrante, el dominio publica SPF, DKIM y DMARC, y el acceso usa 2FA con claves de aplicación para los clientes de correo.',
                'stack' => ['Mailcow', 'Docker', 'Postfix', 'Dovecot', 'Rspamd'],
                'url' => null,
                'logo' => 'assets/img/am-correo.png',
                'codename' => null,
                'status_label' => 'en producción',
                'is_active' => true,
            ],
            [
                'section' => 'infraestructura',
                'title' => 'Respaldos inmutables',
                'category' => 'CONTINUIDAD & RECUPERACIÓN',
                'role' => 'SysAdmin & DevSecOps',
                'description' => 'Respaldos cifrados de los servidores propios y de los sitios de clientes. Cada servidor envía sus copias a un repositorio restic en modo solo-agregar dentro de la nube privada, así un servidor comprometido no puede borrar su propio historial, y desde ahí se replica a Backblaze B2 con bloqueo de objetos en modo compliance. La restauración se probó de verdad, desde disco local y desde la nube, y queda documentada como procedimiento trimestral.',
                'stack' => ['restic', 'rest-server', 'Backblaze B2', 'systemd', 'Bash'],
                'url' => null,
                'logo' => null,
                'codename' => 'backup::restic',
                'status_label' => 'en producción',
                'is_active' => true,
            ],
            [
                'section' => 'infraestructura',
                'title' => 'Monitoreo & supervisor-agent',
                'category' => 'OBSERVABILIDAD & AUTOMATIZACIÓN',
                'role' => 'Developer & SRE',
                'description' => 'Métricas de los servidores con Prometheus y Grafana, recolectadas por la malla WireGuard sin exponer los exportadores a internet. Encima corre supervisor-agent, un agente propio en Python con pruebas automatizadas que revisa el estado de la flota, clasifica los hallazgos con un modelo de lenguaje y avisa por Telegram. Uptime Kuma, alojado fuera de la nube privada, vigila la disponibilidad y recibe los latidos de los respaldos.',
                'stack' => ['Python', 'Prometheus', 'Grafana', 'Uptime Kuma', 'Telegram API'],
                'url' => null,
                'logo' => null,
                'codename' => 'obs::grafana',
                'status_label' => 'en producción',
                'is_active' => true,
            ],
            [
                'section' => 'infraestructura',
                'title' => 'LLM local on-premise',
                'category' => 'IA LOCAL & SEGURIDAD',
                'role' => 'Arquitecto & DevSecOps',
                'description' => 'Servicio de inferencia local: un modelo de lenguaje (gemma-4) corre con llama.cpp compilado para CUDA en una GPU dedicada, dentro de un contenedor sin privilegios de la nube privada. El contenedor no tiene salida a internet y los datos se procesan solo en el host. Modelo elegido con una evaluación de cinco candidatos (clasificación, resistencia a inyección de prompts y resúmenes). Lo usan el panel de correo (resúmenes y clasificación) y un arnés de IA propio, cada aplicación con su propia clave de API; el servicio corre aislado por systemd y corregí los permisos del driver, que dejaba los dispositivos de la GPU abiertos a cualquier proceso del servidor.',
                'stack' => ['llama.cpp', 'CUDA', 'gemma-4', 'Proxmox LXC', 'systemd'],
                'url' => null,
                'logo' => null,
                'codename' => 'ai::llama',
                'status_label' => 'en operación',
                'is_active' => true,
            ],
            [
                'section' => 'infraestructura',
                'title' => 'Hosting administrado',
                'category' => 'INFRAESTRUCTURA COMO CÓDIGO',
                'role' => 'DevOps & Operación',
                'description' => 'Servicio propio de hosting para sitios Laravel de clientes sobre un VPS endurecido: SSH solo con llave, firewall, fail2ban, Docker y Nginx Proxy Manager con certificados automáticos. El aprovisionamiento del servidor es idempotente y está escrito como código: levanta un servidor nuevo desde cero y se puede reaplicar sobre producción sin efectos secundarios. Cada cliente corre aislado con su propia aplicación y base de datos. Hoy atiende a dos clientes en producción.',
                'stack' => ['Bash', 'Docker', 'Nginx Proxy Manager', 'Laravel', 'MySQL'],
                'url' => null,
                'logo' => null,
                'codename' => 'iac::hosting',
                'status_label' => 'en producción',
                'is_active' => true,
            ],

            // ===================== Software & estudio =====================
            [
                'section' => 'software',
                'title' => 'Bridge',
                'category' => 'ORQUESTACIÓN DE AGENTES DE IA',
                'role' => 'Arquitecto & Developer',
                'description' => 'Sistema para coordinar varios agentes de IA (Claude, Codex y MiniMax) que trabajan en paralelo sobre un mismo proyecto. Un orquestador reparte el trabajo y cada agente le responde solo a él, a través de buzones en Git de solo agregar que dejan trazado cada pedido, decisión y entrega. La seguridad está en el diseño: cada agente tiene el permiso mínimo (el estado consolidado solo lo puede escribir quien tiene el token de ese repositorio), el trabajo delegado se aplica en espacios aislados sin commit ni push y los webhooks verifican la firma HMAC. Lo operé durante tres meses en SoulForge, con sesiones simultáneas en varios frentes, y lo generalicé como plantilla pública, que después reutilicé para organizar material académico.',
                'stack' => ['Git', 'Claude Code', 'Codex', 'MiniMax API', 'Node.js', 'Python', 'Docker'],
                'url' => 'https://github.com/c0hete/bridge',
                'logo' => null,
                'codename' => 'ai::bridge',
                'status_label' => 'plantilla pública',
                'is_active' => true,
            ],
            [
                'section' => 'software',
                'title' => 'SoulForge',
                'category' => 'PRESERVACIÓN & ESTUDIO',
                'role' => 'Arquitecto & Developer',
                'description' => 'Proyecto de preservación y estudio de un MMORPG de 2008 sobre AzerothCore, un emulador de código abierto. Los recursos originales del juego no se modifican: el trabajo está en la ingeniería alrededor. Incluye módulos propios en C++ para el servidor, entre ellos un director que arma grupos con compañeros controlados por IA, un launcher de escritorio en Rust con actualizaciones firmadas, un portal en Laravel y despliegue continuo con contenedores.',
                'stack' => ['C++', 'AzerothCore', 'Rust / Tauri', 'Laravel', 'Docker', 'GitHub Actions'],
                'url' => 'https://soulforgewow.com/cliente',
                'logo' => 'assets/img/soulforge_logo.png',
                'codename' => null,
                'status_label' => 'en línea',
                'is_active' => true,
            ],
            [
                'section' => 'software',
                'title' => 'Transcriptor',
                'category' => 'IA LOCAL & HERRAMIENTAS',
                'role' => 'Developer',
                'description' => 'Aplicación web local para transcribir audio a texto con faster-whisper acelerado por GPU. Todo corre en la máquina, sin subir nada a internet: el servidor escucha solo en localhost, muestra el progreso y el consumo de GPU y CPU en vivo, y vuelve a CPU automáticamente si no hay GPU disponible. Nació para transcribir clases y reuniones sin depender de servicios en la nube.',
                'stack' => ['Python', 'FastAPI', 'faster-whisper', 'CUDA'],
                'url' => 'https://github.com/c0hete/transcriptor',
                'logo' => null,
                'codename' => 'ai::whisper',
                'status_label' => 'código abierto',
                'is_active' => true,
            ],

            // MediNet: proyecto de la carrera, presentado en "Software & estudio" (no como "Académico").
            // El contexto real (ramo Desarrollo Seguro de INACAP) queda en la descripcion: nunca como cliente.
            [
                'section' => 'software',
                'title' => 'MediNet AGT',
                'category' => 'DESARROLLO SEGURO & CLOUD',
                'role' => 'Líder de equipo & DevSecOps',
                'description' => 'Módulo de agenda y citas de un sistema de salud, desarrollado por un equipo de cuatro personas que lideré en el ramo Desarrollo Seguro de INACAP. Desplegado en AWS con Terraform: WAF, balanceador con TLS 1.3, dos servidores en zonas distintas sin IP pública y PostgreSQL privado y cifrado en Multi-AZ. El pipeline escanea la infraestructura con Trivy y la aplicación con OWASP ZAP; se probaron en vivo un failover y un ataque controlado, con análisis STRIDE y normativa chilena de salud.',
                'stack' => ['Laravel 13', 'PostgreSQL 16', 'Terraform', 'AWS', 'OWASP ZAP', 'GitHub Actions'],
                'url' => null,
                'logo' => null,
                'codename' => 'inacap::agt',
                'status_label' => '2026 · equipo de 4',
                'is_active' => false,
            ],
        ];
    }
}
