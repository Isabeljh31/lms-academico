{{--
    Cabecera de la pantalla Cursos: título, cifras y buscador a la izquierda;
    la siguiente sesión de clase a la derecha. Sin saludo ni resumen de
    pendientes en prosa: eso ya vive en Inicio, esta pantalla es el catálogo
    de cursos, no un segundo dashboard.
    Recibe $siguienteClase, $todosLosCursos, $conControles y $cifras.
--}}
@php
    $claseCurso = $siguienteClase ? $todosLosCursos->get($siguienteClase->curso_id) : null;
    $detalleClase = $siguienteClase && $claseCurso
        ? collect([
            $claseCurso->codigo,
            $siguienteClase->numero_sesion ? 'Sesión '.$siguienteClase->numero_sesion : $siguienteClase->titulo,
            // Fecha corta: "vie 27 nov" (sin los puntos de las abreviaturas de Carbon).
            str_replace('.', '', $siguienteClase->fecha->locale('es')->isoFormat('ddd D MMM')),
        ])->filter()->join(' · ')
        : null;
    $enfoque = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cielo focus-visible:ring-offset-2';
@endphp

{{-- Tarjeta blanca, todo en una sola fila: título a la izquierda, las cifras al centro y la siguiente
     clase a la derecha, con buscador aparte debajo cuando corresponde. flex-wrap deja que el bloque más
     ancho caiga a su propia línea en pantallas angostas en vez de recortar o encimar texto. --}}
<section aria-label="Mis cursos" class="rounded-[20px] border border-[var(--sec2)] bg-white px-6 py-6 sm:px-9 sm:py-7">
    <div class="flex flex-wrap items-center gap-x-10 gap-y-6">
        <div class="min-w-[220px] flex-1 basis-64">
            <h1 class="break-words text-[30px] font-extrabold leading-tight tracking-[-0.02em] text-[var(--p900)]">Mis cursos</h1>
            <p class="mt-1.5 max-w-[420px] text-[14px] leading-[1.5] text-[var(--muted)]">Contenido, calificación y avance de cada curso a tu cargo.</p>
        </div>

        {{-- Cifras: número junto a su etiqueta de 2 líneas, como las demás pantallas ya migradas. --}}
        <dl class="flex shrink-0 items-center" aria-label="Cifras de tus cursos">
            @foreach ($cifras as $indice => $cifra)
                <div class="flex items-center gap-2.5 {{ $indice > 0 ? 'border-l border-[var(--sec2)] pl-7' : '' }} {{ ! $loop->last ? 'pr-7' : '' }}">
                    <dd class="text-[30px] font-extrabold leading-none tabular-nums tracking-[-0.02em] {{ $cifra['color'] }}">{{ $cifra['valor'] }}</dd>
                    <dt class="whitespace-nowrap text-[12px] leading-[1.3] text-[var(--muted)]">{{ $cifra['etiqueta'][0] }}<br>{{ $cifra['etiqueta'][1] }}</dt>
                </div>
            @endforeach
        </dl>

        {{-- Siguiente clase: hora grande, divisor, rótulo/curso/detalle y el botón, todo en una fila (se envuelve en pantallas angostas). --}}
        <div class="flex shrink-0 flex-wrap items-center gap-x-4 gap-y-3 rounded-2xl bg-[var(--ink)] py-3 pl-5 pr-3 text-white">
            @if ($siguienteClase && $claseCurso)
                <span class="text-[30px] font-extrabold leading-none tabular-nums">{{ $siguienteClase->fecha->format('H:i') }}</span>
                <div class="min-w-0 border-l border-white/15 pl-4">
                    <p class="rotulo text-[var(--lime)]">Siguiente clase</p>
                    <p class="mt-0.5 truncate text-[16px] font-bold leading-tight" title="{{ $claseCurso->nombre }}">{{ $claseCurso->nombre }}</p>
                    <p class="truncate text-[12px] text-[var(--claro)]" title="{{ $detalleClase }}">{{ $detalleClase }}</p>
                </div>
                <a href="{{ route('cursos.show', $claseCurso) }}" wire:navigate
                    aria-label="Ver sesión: {{ $claseCurso->nombre }}, {{ $siguienteClase->fecha->locale('es')->isoFormat('dddd D [a las] HH:mm') }}"
                    class="ml-auto inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-white px-4 py-[11px] text-[13.5px] font-bold text-[var(--ink)] transition-colors hover:bg-[var(--mint)] motion-reduce:transition-none {{ $enfoque }} focus-visible:ring-offset-[var(--ink)]">
                    Ver sesión
                    <x-icono nombre="flecha-derecha" class="h-[14px] w-[14px]" />
                </a>
            @else
                <span class="rotulo text-[var(--lime)]">Siguiente clase</span>
                <p class="text-[16px] font-bold leading-tight">Sin clases programadas</p>
            @endif
        </div>
    </div>

    {{-- Buscador: la propiedad "busqueda" de ListaCursos solo filtra con MIN_CONTROLES cursos o más. --}}
    @if ($conControles)
        <label class="mt-5 flex h-[46px] max-w-[560px] items-center gap-2.5 rounded-xl border border-[var(--sec2)] bg-[var(--mint)] px-3 text-[var(--muted)] focus-within:ring-2 focus-within:ring-cielo">
            <x-icono nombre="lupa" class="h-[18px] w-[18px] shrink-0" />
            <span class="sr-only">Buscar curso por nombre o código</span>
            <input type="search" wire:model.live.debounce.350ms="busqueda" placeholder="Buscar curso por nombre o código" autocomplete="off"
                class="w-full min-w-0 border-0 bg-transparent p-0 text-[15px] text-[var(--ink)] placeholder:text-[var(--muted)] focus:outline-none focus:ring-0">
        </label>
    @endif
</section>
