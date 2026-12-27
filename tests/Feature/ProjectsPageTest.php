<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_seeder_es_idempotente(): void
    {
        $this->seed(ProjectSeeder::class);
        $total = Project::count();
        $this->seed(ProjectSeeder::class);

        $this->assertGreaterThan(0, $total);
        $this->assertSame($total, Project::count(), 'Correr el seeder dos veces no debe duplicar proyectos');
        $this->assertSame($total, Project::distinct()->count('title'), 'No debe haber titulos repetidos');
    }

    public function test_el_seeder_reemplaza_contenido_viejo(): void
    {
        Project::create([
            'title' => 'SUSTANTIVA', 'category' => 'x', 'role' => 'x', 'description' => 'x', 'stack' => ['x'],
        ]);

        $this->seed(ProjectSeeder::class);

        $this->assertFalse(Project::where('title', 'SUSTANTIVA')->exists());
    }

    public function test_trayectoria_profesional_primero_en_produccion_y_sin_enlaces(): void
    {
        $this->seed(ProjectSeeder::class);

        $orden = Project::orderBy('sort_order')->orderBy('id')->get();
        $this->assertSame('Vanadio', $orden->first()->title);

        $profesionales = $orden->where('section', 'profesional');
        $this->assertSame(['Vanadio', 'Meet Energiza (BigBlueButton)', 'Aula Virtual Energiza', 'Sustantiva'], $profesionales->pluck('title')->values()->all());
        foreach ($profesionales as $proyecto) {
            $this->assertNull($proyecto->url, "{$proyecto->title}: sin enlace a sitios que ya no se administran");
            $this->assertSame('en producción', $proyecto->status_label);
        }

        // Todo proyecto pertenece a un grupo que la vista sabe mostrar.
        $this->assertEmpty($orden->pluck('section')->diff(['profesional', 'infraestructura', 'software', 'academico']));
    }

    public function test_la_pagina_muestra_indice_y_detalle(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/proyectos')
            ->assertOk()
            ->assertSeeInOrder(['Trayectoria profesional', 'Infraestructura propia', 'Software &amp; estudio'], false)
            // MediNet va en "Software & estudio": el grupo "Académico" queda vacio y no se muestra
            ->assertSeeInOrder(['Software &amp; estudio', 'MediNet AGT'], false)
            ->assertSee('data-proyecto="vanadio"', false)
            ->assertSee('id="proyecto-nube-privada-on-premise"', false)
            ->assertSee('id="m-medinet-agt"', false)
            ->assertSee('cloud::proxmox')
            ->assertSee('ai::bridge')
            ->assertSee('href="https://github.com/c0hete/bridge"', false)
            ->assertDontSee('stable_release');
    }

    public function test_sobre_mi_cierra_energiza_y_muestra_trabajo_actual(): void
    {
        $this->get('/sobre-mi')
            ->assertOk()
            ->assertSee('Ene 2025 — Jul 2026')
            ->assertSeeInOrder(['Administrador de infraestructura y hosting', 'Jul 2026 — Presente', 'Energiza SpA']);
    }
}
