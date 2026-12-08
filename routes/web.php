<?php

use App\Http\Controllers\ContactController;
use App\Models\Project;
use App\Services\BannedIps;
use App\Services\ThreatStats;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| El sitio tiene 3 páginas pensadas para un reclutador (rediseño 2026-12-08):
|   /          resumen: quién soy, métricas de seguridad en vivo, experiencia,
|              proyectos destacados, habilidades y contacto.
|   /sobre-mi  trayectoria completa: experiencia, habilidades, educación.
|   /proyectos índice + detalle de todos los proyectos.
| Las páginas viejas (/stack, /seguridad, /contacto) redirigen con 301.
*/

Route::get('/', function (ThreatStats $threats, BannedIps $banned) {
    // Proyectos que se destacan en el inicio (slug del título, en este orden).
    $orden = ['vanadio', 'nube-privada-on-premise', 'hosting-administrado', 'medinet-agt'];

    $proyectos = Project::orderBy('sort_order')->get();
    $destacados = $proyectos->toBase()
        ->keyBy(fn ($p) => Str::slug($p->title))
        ->only($orden)
        ->sortBy(fn ($p, $slug) => array_search($slug, $orden));

    return view('sections.home', [
        'threats' => $threats->stats(topLimit: 4),
        'banned' => $banned->stats(),
        'destacados' => $destacados,
        'totalProyectos' => $proyectos->count(),
    ]);
})->name('home');

// Trayectoria: experiencia, habilidades, educación y certificaciones
Route::get('/sobre-mi', function () {
    return view('sections.about');
})->name('about');

// Páginas absorbidas por el rediseño: se conservan las URLs viejas (enlaces
// compartidos, buscadores) redirigiendo de forma permanente a su nuevo lugar.
Route::permanentRedirect('/stack', '/sobre-mi')->name('stack');
Route::permanentRedirect('/seguridad', '/#seguridad')->name('security');
Route::permanentRedirect('/contacto', '/#contacto')->name('contact.index');

// Endpoints JSON para el botón "actualizar" de las métricas del inicio.
// Devuelven el dato FRESCO (saltan el cache) desde la DB propia.
// throttle:5,1 = máx 5 req/min por IP → 429 si se supera.
Route::middleware('throttle:5,1')->group(function () {
    Route::get('/api/telemetria/ataques', function (ThreatStats $threats) {
        return response()->json($threats->stats(topLimit: 4, fresh: true));
    })->name('api.ataques');

    Route::get('/api/telemetria/baneos', function (BannedIps $banned) {
        return response()->json($banned->stats(fresh: true));
    })->name('api.baneos');
});

// security.txt (RFC 9116): canal estándar para reportar vulnerabilidades.
// Coherente con el perfil DevSecOps. Sirve en ambas rutas que define el RFC.
Route::get('/.well-known/security.txt', function () {
    $expires = now()->addYear()->startOfDay()->toIso8601ZuluString();
    $body = "Contact: mailto:jose@alvaradomazzei.cl\n"
          ."Expires: {$expires}\n"
          ."Preferred-Languages: es, en\n"
          ."Canonical: https://alvaradomazzei.cl/.well-known/security.txt\n";

    return response($body, 200)->header('Content-Type', 'text/plain; charset=utf-8');
})->name('security-txt');

// Descarga del CV — servido por Laravel (no URL estática) con rate-limit.
// /cv = español, /cv/en = inglés. Anti-scraping: un crawler que intente bajarlo
// masivamente recibe 429.
Route::get('/cv/{idioma?}', function (string $idioma = 'es') {
    // En resources/ (parte del código, no en storage/ que es de www-data) para
    // que el `git reset` del deploy —que corre como master— pueda escribirlo.
    $path = resource_path($idioma === 'en' ? 'cv/cv-en.pdf' : 'cv/cv.pdf');
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="CV-Jose-Alvarado-Mazzei-'.strtoupper($idioma).'.pdf"',
        'X-Robots-Tag' => 'noindex, nofollow',
    ]);
})->whereIn('idioma', ['es', 'en'])->middleware('throttle:10,1')->name('cv');

// Proyectos: índice + detalle
Route::get('/proyectos', function () {
    $projects = Project::orderBy('sort_order')->orderBy('id')->get();

    return view('sections.projects', compact('projects'));
})->name('projects.index');

// Formulario de contacto (vive al final del inicio, en /#contacto).
// throttle:3,10 = máx 3 envíos por IP cada 10 min → 429 si se supera. Corta el
// abuso automatizado del formulario (bots que lo martillaban generando correo basura).
Route::post('/contacto', [ContactController::class, 'submit'])
    ->middleware('throttle:3,10')
    ->name('contact.submit');

// robots.txt dinámico: en prod permite indexar; en staging/local bloquea TODO
// (que Google no indexe el entorno de pruebas). Sirve como ruta porque el archivo
// estático no conoce el entorno.
Route::get('/robots.txt', function () {
    if (app()->environment('production')) {
        $body = "User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n";
    } else {
        $body = "User-agent: *\nDisallow: /\n";
    }

    return response($body, 200)->header('Content-Type', 'text/plain');
})->name('robots');

// Sitemap dinámico (se mantiene solo al agregar rutas acá)
Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'monthly'],
        ['loc' => url('/sobre-mi'), 'priority' => '0.9', 'changefreq' => 'monthly'],
        ['loc' => url('/proyectos'), 'priority' => '0.9', 'changefreq' => 'monthly'],
    ];

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
