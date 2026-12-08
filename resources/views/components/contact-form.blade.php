{{-- Formulario de contacto (final del inicio, ancla #contacto).
     El POST va a ContactController@submit, que vuelve a /#contacto con el resultado. --}}
<form id="contact-form" action="{{ route('contact.submit') }}" method="POST" novalidate
      {{ $attributes->merge(['class' => 'relative space-y-5 p-6 md:p-8 bg-slate-900/40 border border-white/10 rounded-lg']) }}>
    @csrf

    @if (session('success'))
        <div role="status" class="flex items-start gap-3 p-4 bg-cyan-500/10 border border-cyan-500/30 rounded text-cyan-200 text-sm">
            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-cyan-400"></span>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 bg-red-500/10 border border-red-500/30 rounded text-red-200 text-sm">
            <p class="font-medium mb-1">No se pudo enviar el mensaje:</p>
            <ul class="list-disc list-inside space-y-0.5 text-red-200/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Honeypot anti-bot: fuera de pantalla, invisible para humanos. Los bots que
         rellenan todos los campos lo llenan; el ContactController descarta esos
         envíos silenciosamente. No usar display:none (algunos bots lo detectan). --}}
    <div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
        <label for="website">No llenar este campo</label>
        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div class="flex flex-col gap-2">
            <label for="cf-nombre" class="text-sm font-medium text-slate-300">Nombre</label>
            <input id="cf-nombre" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                   class="bg-[#020617] border border-slate-700 rounded px-4 py-3 text-slate-100 placeholder:text-slate-600 focus:border-cyan-500 focus:outline-none transition-colors @error('name') border-red-500/60 @enderror">
        </div>
        <div class="flex flex-col gap-2">
            <label for="cf-correo" class="text-sm font-medium text-slate-300">Correo</label>
            <input id="cf-correo" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   class="bg-[#020617] border border-slate-700 rounded px-4 py-3 text-slate-100 placeholder:text-slate-600 focus:border-cyan-500 focus:outline-none transition-colors @error('email') border-red-500/60 @enderror">
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <label for="cf-mensaje" class="text-sm font-medium text-slate-300">Mensaje</label>
        <textarea id="cf-mensaje" name="message" rows="4" required
                  placeholder="Cuéntame del cargo o del proyecto"
                  class="bg-[#020617] border border-slate-700 rounded px-4 py-3 text-slate-100 placeholder:text-slate-600 focus:border-cyan-500 focus:outline-none transition-colors resize-y @error('message') border-red-500/60 @enderror">{{ old('message') }}</textarea>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
        <p class="text-xs text-slate-500">Respondo dentro de 24 a 48 horas.</p>
        <button type="submit" data-enviar
                class="px-6 py-3 bg-cyan-500/15 border border-cyan-500/50 text-cyan-200 font-medium text-sm uppercase tracking-[0.14em] rounded-sm hover:bg-cyan-500/25 hover:border-cyan-400 transition-all disabled:opacity-50 disabled:cursor-wait">
            Enviar mensaje
        </button>
    </div>
</form>
