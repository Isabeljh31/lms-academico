@php
    $chip = 'inline-flex min-h-11 items-center gap-1.5 rounded-full border px-3 text-[13px] font-semibold transition sm:min-h-8 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cielo focus-visible:ring-offset-2';
    $chipActivo = 'border-azul-oscuro bg-azul-oscuro text-white';
    $chipInactivo = 'border-celeste bg-celeste/60 text-imperial hover:border-azul-oscuro/40 hover:bg-celeste';
    // Esta pantalla la ven Profesor y Estudiante (su tema petróleo/mostaza); el Supervisor
    // tiene su propio apartado (admin.comunicados.index) y no pasa por aquí en la práctica,
    // pero --mostaza solo existe bajo .tema-profesor: se evita por si acaso.
    $conMostaza = \App\View\Components\PanelProfesorLayout::usaLayoutCompartido(auth()->user());
    $claseBordeInstitucional = $conMostaza ? 'border-[var(--mostaza)]' : 'border-azul-oscuro';
    $claseIconoInstitucional = $conMostaza ? 'text-[var(--mostaza-oscura)] dark:text-[var(--mostaza)]' : 'text-azul-oscuro dark:text-azul-fondo';
    $claseBadgeInstitucional = $conMostaza ? 'bg-[var(--mostaza)]/15 text-[var(--mostaza-oscura)] dark:bg-[var(--mostaza)]/20 dark:text-[var(--mostaza)]' : 'bg-celeste text-azul-oscuro dark:bg-azul-oscuro/20 dark:text-azul-fondo';
@endphp

<div class="pb-8">
    <div class="mx-auto max-w-[1560px] space-y-6 px-4 sm:px-6 lg:px-10">
        <x-gestion.encabezado titulo="Comunicados" descripcion="Avisos institucionales para ti." />

        @if ($total === 0)
            <x-gestion.vacio icono="megafono" titulo="Sin comunicados." descripcion="Los avisos de la institución aparecerán aquí." />
        @else
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar comunicados">
                @foreach (['todos' => ['Todos', $total], 'urgentes' => ['Urgentes', $urgentes], 'institucionales' => ['Institucionales', $institucionales]] as $valor => [$etiqueta, $cantidad])
                    <button type="button" wire:click="$set('filtro', '{{ $valor }}')" aria-pressed="{{ $filtro === $valor ? 'true' : 'false' }}"
                        class="{{ $chip }} {{ $filtro === $valor ? $chipActivo : $chipInactivo }}">{{ $etiqueta }} {{ $cantidad }}</button>
                @endforeach
            </div>

            <div class="space-y-3">
                @forelse ($comunicados as $comunicado)
                    @php $leido = $idsLeidos->contains($comunicado->id); @endphp
                    <a href="{{ route('comunicados.show', $comunicado) }}" wire:navigate wire:key="comunicado-{{ $comunicado->id }}"
                        class="block rounded-[18px] border-l-4 bg-white dark:bg-azul-superficie-oscura p-4 shadow-[0_1px_2px_rgba(9,59,59,0.06),0_4px_14px_rgba(9,59,59,0.04)] dark:shadow-none transition hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0 {{ $leido ? 'opacity-70' : '' }} {{ $comunicado->prioridad === 'urgente' ? 'border-red-400' : $claseBordeInstitucional }}">
                        <div class="flex items-start gap-3.5">
                            <span class="mt-0.5 shrink-0 {{ $comunicado->prioridad === 'urgente' ? 'text-red-600 dark:text-red-400' : $claseIconoInstitucional }}">
                                <x-icono :nombre="$comunicado->prioridad === 'urgente' ? 'alerta' : 'megafono'" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full px-2 py-0.5 text-xs font-bold uppercase tracking-wide {{ $comunicado->prioridad === 'urgente' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' : $claseBadgeInstitucional }}">
                                        {{ $comunicado->prioridad === 'urgente' ? 'Urgente' : 'Institucional' }}
                                    </span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $comunicado->created_at->diffForHumans() }}</span>
                                    @unless ($leido)
                                        <span class="h-1.5 w-1.5 rounded-full bg-azul-oscuro dark:bg-azul-fondo" aria-hidden="true"></span>
                                        <span class="sr-only">Sin leer</span>
                                    @endunless
                                </div>
                                <h2 class="mt-1 break-words text-base font-bold text-texto dark:text-slate-100">{{ $comunicado->titulo }}</h2>
                                <p class="mt-0.5 line-clamp-2 whitespace-pre-line text-sm text-slate-600 dark:text-slate-300">{{ $comunicado->contenido }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <x-gestion.vacio icono="filtro" titulo="Nada en este filtro." descripcion="Elige otro filtro para ver los demás comunicados." />
                @endforelse
            </div>

            <div>{{ $comunicados->links() }}</div>
        @endif
    </div>
</div>
