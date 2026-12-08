<?php

namespace Tests\Feature;

use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Inicio como resumen para reclutadores (rediseño 2026-12-08): nombre y título
 * visibles, CV a un clic, métricas reales de seguridad, proyectos destacados y
 * contacto en la misma página. Las páginas viejas redirigen a su nuevo lugar.
 */
class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_inicio_muestra_quien_soy_y_el_cv(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('José Alvarado Mazzei')
            ->assertSee('Full Stack Developer & DevSecOps Engineer', false)
            ->assertSee('href="'.route('cv').'"', false)
            ->assertSee('href="'.route('cv', ['idioma' => 'en']).'"', false)
            ->assertSee('id="contacto"', false)
            ->assertSee('action="'.route('contact.submit').'"', false);
    }

    public function test_el_cv_se_descarga_en_espanol_y_en_ingles(): void
    {
        $this->get('/cv')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->get('/cv/en')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->get('/cv/fr')->assertNotFound();
    }

    public function test_el_inicio_no_usa_jerga_de_terminal(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('CONTACT_SYS')
            ->assertDontSee('System Status')
            ->assertDontSee('Ejecutar_Envio')
            ->assertDontSee('Payload::');
    }

    public function test_el_inicio_destaca_proyectos_enlazados_a_su_detalle(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Vanadio', 'Nube privada on-premise', 'Hosting administrado', 'Bridge'])
            ->assertSee('/proyectos#vanadio', false)
            ->assertSee('/proyectos#bridge', false)
            ->assertSee('Ver los 13 proyectos');
    }

    public function test_las_metricas_de_seguridad_salen_de_los_datos_reales(): void
    {
        DB::table('threat_probes')->insert([
            ['pattern' => '.env', 'category' => 'secret', 'hits' => 1500, 'created_at' => now(), 'updated_at' => now()],
            ['pattern' => 'wp-admin', 'category' => 'probe', 'hits' => 500, 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::table('banned_ips')->insert([
            ['ip_masked' => '1.2.x.x', 'ip_hash' => 'a', 'country' => 'CN', 'banned_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['ip_masked' => '3.4.x.x', 'ip_hash' => 'b', 'country' => 'US', 'banned_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="seguridad"', false)
            ->assertSee('2.000')   // sondeos totales
            ->assertSee('1.500')   // intentos de robar secretos
            ->assertSee('países de origen');
    }

    public function test_sin_datos_de_seguridad_no_se_muestra_el_panel(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="seguridad"', false);
    }

    public function test_las_paginas_viejas_redirigen_a_su_nuevo_lugar(): void
    {
        $this->get('/stack')->assertStatus(301)->assertRedirect('/sobre-mi');
        $this->get('/seguridad')->assertStatus(301)->assertRedirect('/#seguridad');
        $this->get('/contacto')->assertStatus(301)->assertRedirect('/#contacto');
    }

    public function test_el_formulario_vuelve_a_la_seccion_de_contacto_con_errores_claros(): void
    {
        Mail::fake();

        $this->post('/contacto', ['name' => '', 'email' => '', 'message' => ''])
            ->assertRedirect(route('home').'#contacto')
            ->assertSessionHasErrors(['name' => 'Escribe tu nombre.']);

        Mail::assertNothingSent();
    }

    public function test_el_honeypot_simula_exito_sin_enviar_correo(): void
    {
        Mail::fake();

        $this->post('/contacto', ['website' => 'spam', 'name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'x'])
            ->assertRedirect(route('home').'#contacto')
            ->assertSessionHas('success');

        Mail::assertNothingSent();
    }

    public function test_el_sitemap_lista_solo_las_tres_paginas(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(url('/sobre-mi'), false)
            ->assertSee(url('/proyectos'), false)
            ->assertDontSee(url('/stack'), false)
            ->assertDontSee(url('/seguridad'), false);
    }
}
