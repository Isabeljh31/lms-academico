{{--
    "En tu radar": tira de una fila con los cierres de los próximos 7 días
    (el siguiente de cada curso, hasta 4). Recibe $resumen, $todosLosCursos y $enfoque.

    Flexbox, no grid de columnas fijas: con 1 solo elemento (el caso más común)
    una rejilla de 4 columnas iguales lo aprieta a un cuarto del ancho y el
    texto se parte feo. Con flex-wrap cada elemento toma el ancho que
    necesita y, si no caben todos, el sobrante baja a su propia línea.
--}}
@php
    $limiteRadar = now()->addDays(7)->endOfDay();
    $radar = collect($resumen)
        ->filter(fn (array $datos) => $datos['cierre'] && $datos['cierre']['fecha']->lte($limiteRadar))
        ->sortBy(fn (array $datos) => $datos['cierre']['fecha'])
        ->take(4);
@endphp

<aside aria-labelledby="titulo-radar"
    class="flex flex-wrap items-center gap-x-5 gap-y-3 rounded-2xl border border-[var(--sec2)] bg-white px-5 py-3.5">
    <h2 id="titulo-radar" class="shrink-0 text-[16px] font-bold leading-tight text-[var(--p900)] lg:border-r lg:border-[var(--sec2)] lg:pr-5">
        <span class="rotulo mb-0.5 block text-[var(--p700)]">Próximos 7 días</span>
        En tu radar
    </h2>

    @if ($radar->isEmpty())
        <p class="min-w-0 flex-1 text-[12.5px] text-[var(--muted)]">Nada vence esta semana.</p>
    @else
        <ul class="flex min-w-0 flex-1 flex-wrap items-center gap-x-5 gap-y-3" role="list">
            @foreach ($radar as $cursoId => $datos)
                @php $fecha = $datos['cierre']['fecha']; @endphp
                <li wire:key="radar-{{ $cursoId }}" class="flex min-w-[180px] max-w-full items-center gap-3 border-l border-[var(--sec2)] pl-4 first:border-l-0 first:pl-0">
                    <span class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-[var(--warn100)] text-[var(--warn800)]">
                        <span class="text-[18px] font-extrabold leading-none tabular-nums">{{ $fecha->format('d') }}</span>
                        <span class="rotulo mt-0.5 font-bold">{{ rtrim($fecha->locale('es')->isoFormat('MMM'), '.') }}</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-[15px] font-bold leading-tight text-[var(--p900)]" title="{{ $datos['cierre']['titulo'] }}">{{ $datos['cierre']['titulo'] }}</span>
                        <span class="block truncate text-[13px] text-[var(--muted)]">{{ $todosLosCursos->get($cursoId)?->nombre }}@if ($datos['cierre']['tipo'] !== 'evaluacion') · {{ $fecha->format('H:i') }}@endif</span>
                    </span>
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('evento-calendario.index') }}" wire:navigate
        class="ml-auto inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg text-[13px] font-bold text-[var(--p700)] hover:underline {{ $enfoque }}">
        Ver calendario completo
        <x-icono nombre="flecha-derecha" class="h-[14px] w-[14px]" />
    </a>
</aside>
