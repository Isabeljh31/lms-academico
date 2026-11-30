{{--
    Tarea de la lista izquierda: colapsada muestra solo el título y el total por calificar;
    la flechita despliega el detalle (tipo, avance y urgencia). Elegirla (clic en el título)
    la abre a la derecha. Si ya está calificada del todo (solo con "Incluir ya calificadas"),
    se muestra atenuada y con check.
    Recibe $grupoTarea (de Index::agruparPorTarea), $conCurso (sin agrupar por curso),
    $seleccionada, $colorUrgencia, $puntoUrgencia, $plural y $enfoque.
--}}
@php
    $Index = \App\Livewire\Profesor\PorCalificar\Index::class;
    $activa = $seleccionada && $seleccionada['tarea']->id === $grupoTarea['tarea']->id;
    $primeraLista = $grupoTarea['primera'];
    $avance = $grupoTarea['avance'];
    $etiqueta = 'whitespace-nowrap inline-flex items-center gap-1 rounded-full bg-[#F4F0E8] px-[7px] py-px text-[11px] font-bold text-[#57524A]';
    $idDetalle = 'tarea-detalle-'.$grupoTarea['tarea']->id;
@endphp

{{-- Empieza colapsada siempre, incluso si ya está elegida: el profesor la despliega con la flechita. --}}
<div wire:key="tarea-lista-{{ $grupoTarea['tarea']->id }}" x-data="{ abierto: false }"
    class="my-0.5 rounded-[10px] border-[1.5px] transition-colors motion-reduce:transition-none {{ $conCurso ? 'w-full' : 'ml-11 w-[calc(100%-2.75rem)]' }} {{ $activa ? 'border-[var(--p700)] bg-[var(--mint)]' : 'border-transparent hover:bg-[#F4F0E8]' }} {{ $grupoTarea['completa'] && ! $activa ? 'opacity-70' : '' }}">
    <div class="flex items-start gap-1">
        <button type="button" wire:click="$set('tarea', {{ $grupoTarea['tarea']->id }})"
            @if ($activa) aria-current="true" @endif
            class="min-w-0 flex-1 rounded-[10px] px-3 py-[9px] text-left {{ $enfoque }}">
            @if ($conCurso)
                <span class="block break-words text-[11px] font-bold uppercase tracking-[0.08em] text-[#57524A]">{{ $grupoTarea['tarea']->curso->nombre }} · {{ $Index::etiquetaSemana($grupoTarea['semana']) }}</span>
            @endif
            <span class="flex items-start gap-1.5">
                @if ($grupoTarea['completa'])
                    <x-icono nombre="check-circulo" class="mt-px h-[15px] w-[15px] shrink-0 text-[var(--p700)]" />
                @endif
                <span class="block break-words text-[13.5px] font-bold leading-tight text-[var(--p900)]">{{ $grupoTarea['tarea']->titulo }}</span>
            </span>
            <span x-show="! abierto" class="mt-1 block text-[12.5px] text-[#3F3B34]">
                @if ($grupoTarea['total'] > 0)
                    <strong class="text-[var(--p900)]">{{ $grupoTarea['total'] }}</strong> por calificar
                @else
                    Todo calificado
                @endif
            </span>
        </button>
        <button type="button" x-on:click.stop="abierto = ! abierto" x-bind:aria-expanded="abierto" aria-controls="{{ $idDetalle }}"
            aria-label="{{ $grupoTarea['tarea']->titulo }}: mostrar más detalle"
            class="mt-[11px] mr-2 shrink-0 rounded p-0.5 text-[#6B6559] hover:text-[var(--p900)] {{ $enfoque }}">
            <x-icono nombre="flecha-abajo" class="h-[14px] w-[14px] transition-transform motion-reduce:transition-none" x-bind:class="abierto && 'rotate-180'" />
        </button>
    </div>
    <div id="{{ $idDetalle }}" x-show="abierto" x-collapse x-cloak class="px-3 pb-[9px]">
        <span class="flex flex-wrap items-center gap-1">
            <span class="{{ $etiqueta }}">
                <x-icono nombre="{{ $grupoTarea['grupal'] ? 'usuarios' : 'persona' }}" class="h-3 w-3" />
                {{ $grupoTarea['grupal'] ? 'Grupal' : 'Individual' }}
            </span>
            @if ($mostrarTipo)
                <span class="{{ $etiqueta }}">{{ $Index::TIPOS[$grupoTarea['tipo']] }}</span>
            @endif
        </span>
        <span class="mt-1 block text-[12.5px] text-[#3F3B34]">
            {{ $avance['calificadas'] }} de {{ $avance['total'] }} {{ $grupoTarea['grupal'] ? ($avance['total'] === 1 ? 'grupo calificado' : 'grupos calificados') : ($avance['total'] === 1 ? 'calificada' : 'calificadas') }}
            @if ($grupoTarea['total'] > 0)
                · <strong class="text-[var(--p900)]">{{ $grupoTarea['total'] }}</strong> por calificar
            @endif
        </span>
        @if ($grupoTarea['total'] > 0)
            <span class="mt-1 flex items-center gap-1.5 text-[12.5px] font-semibold {{ $colorUrgencia[$primeraLista['urgencia']] }}">
                <span class="h-[9px] w-[9px] shrink-0 rounded-full {{ $puntoUrgencia[$primeraLista['urgencia']] }}" aria-hidden="true"></span>
                la más antigua espera {{ $Index::textoEspera($primeraLista['dias']) }}
            </span>
        @endif
    </div>
</div>
