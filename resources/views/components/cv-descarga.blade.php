@props(['variante' => 'boton', 'origen' => null])

{{--
    Descarga del CV con selector de idioma: ES (/cv) y EN (/cv/en).
    Variantes: 'boton' (portadas), 'nav' (barra de escritorio), 'movil' (barra del celular),
    'texto' (pie de página).
--}}
@php
    $idiomas = [
        ['es', 'ES', 'CV en español (PDF)', route('cv')],
        ['en', 'EN', 'CV in English (PDF)', route('cv', ['idioma' => 'en'])],
    ];
    $tam = match ($variante) {
        'nav' => ['caja' => 'text-[12px]', 'celda' => 'px-3 py-2'],
        'movil' => ['caja' => 'text-xs', 'celda' => 'px-2.5 py-2'],
        default => ['caja' => 'text-sm', 'celda' => 'px-4 py-3'],
    };
@endphp

@if ($variante === 'texto')
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
        <span class="text-slate-400">CV</span>
        @foreach ($idiomas as [$codigo, $etiqueta, $titulo, $href])
            @unless ($loop->first)<span class="text-slate-600" aria-hidden="true">·</span>@endunless
            <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" title="{{ $titulo }}" aria-label="{{ $titulo }}"
               data-umami-event="cv_download" data-umami-event-idioma="{{ $codigo }}" @if($origen) data-umami-event-origen="{{ $origen }}" @endif
               class="font-medium text-cyan-400 hover:text-cyan-300 transition-colors">{{ $etiqueta }}</a>
        @endforeach
    </span>
@else
    <div role="group" aria-label="Descargar CV"
         {{ $attributes->merge(['class' => "inline-flex items-stretch border border-cyan-500/50 rounded-sm overflow-hidden font-medium uppercase tracking-[0.14em] {$tam['caja']}"]) }}>
        <span class="flex items-center gap-2 bg-cyan-500/15 text-cyan-200 {{ $tam['celda'] }}">
            <svg class="w-4 h-4 shrink-0 {{ $variante === 'movil' ? 'max-[359px]:hidden' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
            {{ $variante === 'movil' ? 'CV' : 'Descargar CV' }}
        </span>
        @foreach ($idiomas as [$codigo, $etiqueta, $titulo, $href])
            <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" title="{{ $titulo }}" aria-label="{{ $titulo }}"
               data-umami-event="cv_download" data-umami-event-idioma="{{ $codigo }}" @if($origen) data-umami-event-origen="{{ $origen }}" @endif
               class="flex items-center border-l border-cyan-500/40 text-cyan-100 hover:bg-cyan-500/25 hover:text-white transition-colors {{ $tam['celda'] }}">{{ $etiqueta }}</a>
        @endforeach
    </div>
@endif
