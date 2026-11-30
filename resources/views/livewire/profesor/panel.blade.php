@use('App\Services\Reportes\PanelProfesor')
@php
    // Estilos del Panel del Profesor (mockup "Panel"), con los tokens de la paleta LearnUp.
    $tarjeta = 'rounded-2xl border border-celeste bg-white';
    // Títulos de sección en serif (tema del Profesor), sin el ícono de color.
    $tituloSeccion = 'flex items-center gap-2.5 text-[26px] leading-tight text-texto';
    $iconoSeccion = 'hidden';
    $eyebrow = 'text-xs font-semibold uppercase tracking-wide text-slate-500';
    $pastilla = 'inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-bold';
    $enfoque = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cielo focus-visible:ring-offset-2';
    $boton = "inline-flex min-h-11 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg px-4 text-sm font-semibold transition active:scale-[.97] motion-reduce:transition-none motion-reduce:active:scale-100 {$enfoque}";
    $botonPrimario = "{$boton} bg-azul-oscuro text-white shadow-sm hover:bg-azul-fondo";
    $botonSecundario = "{$boton} border border-slate-200 bg-white text-texto hover:border-azul-oscuro hover:text-azul-oscuro";
    $botonFila = "{$botonPrimario} sm:min-h-9 sm:px-3.5 sm:text-[13px]";
    $botonFilaSecundario = "{$botonSecundario} sm:min-h-9 sm:px-3.5 sm:text-[13px]";
    $chip = "inline-flex min-h-11 items-center gap-1.5 rounded-full border px-3 text-[13px] font-semibold transition sm:min-h-8 motion-reduce:transition-none {$enfoque}";
    $chipActivo = 'border-azul-oscuro bg-azul-oscuro text-white';
    $chipInactivo = 'border-celeste bg-celeste/60 text-imperial hover:border-azul-oscuro/40 hover:bg-celeste';
    $enlacePie = "flex min-h-11 items-center justify-between gap-3 border-t border-celeste bg-fondo/60 px-5 text-sm font-semibold text-azul-oscuro transition hover:bg-celeste motion-reduce:transition-none {$enfoque} focus-visible:ring-inset focus-visible:ring-offset-0";
    $fila = 'border-t border-celeste px-5 py-2.5 transition hover:bg-fondo motion-reduce:transition-none';

    $plural = fn (int $n, string $uno, string $varios) => $n === 1 ? "1 {$uno}" : "{$n} {$varios}";
    $nota = fn (?float $valor) => $valor === null ? null : number_format($valor, 1, ',', '');
    $hoy = now()->locale('es')->isoFormat('dddd D [de] MMMM');
    $tiposProximos = ['todo' => 'Todo', 'cierre' => 'Cierres', 'contenido' => 'Contenido por subir', 'evaluacion' => 'Evaluaciones'];
@endphp

<div class="flex flex-col gap-5">
    {{-- Bienvenida: fecha en rótulo, saludo en serif (el nombre en cursiva) e indicadores. --}}
    <section aria-label="Resumen" class="rounded-2xl border border-celeste bg-white px-5 py-6 sm:px-8 sm:py-7">
        <header class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="rotulo text-[var(--muted)]">{{ $hoy }}</p>
                {{-- El saludo se calcula en el navegador (hora local del profesor); el servidor envía "Hola". --}}
                <h1 class="mt-2 break-words text-[28px] text-texto sm:text-[34px]">
                    <span x-data="{ saludo: 'Hola' }"
                        x-init="const hora = new Date().getHours(); saludo = hora >= 5 && hora < 12 ? 'Buenos días' : (hora >= 12 && hora < 19 ? 'Buenas tardes' : 'Buenas noches')"
                        x-text="saludo">Hola</span>, <em>{{ \Illuminate\Support\Str::of((string) $profesor->name)->trim()->before(' ')->value() ?: $profesor->name }}</em>.
                </h1>
                <p class="mt-3 text-[15px] text-[var(--muted)]">Resumen de tus cursos y pendientes.</p>
            </div>
            <span class="rotulo rounded-full bg-fondo px-3 py-1 text-[var(--p700)]">Rol: Profesor</span>
        </header>

        {{-- Indicadores --}}
        <div aria-label="Indicadores" role="group" class="mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
            @php
                $indicadores = [
                    ['etiqueta' => 'Cursos a cargo', 'valor' => $indicadores['cursos'], 'detalle' => null,
                        'ruta' => route('cursos.index'), 'aria' => 'Cursos a cargo: '.$indicadores['cursos'].'. Ver mis cursos'],
                    ['etiqueta' => 'Por calificar', 'valor' => $indicadores['porCalificar'], 'detalle' => 'entregas', 'ayuda' => 'Cada grupo cuenta como 1.',
                        'ruta' => route('docente.por-calificar'), 'aria' => 'Por calificar: '.$indicadores['porCalificar'].' entregas'],
                    ['etiqueta' => 'Estudiantes en riesgo', 'valor' => $indicadores['estudiantesEnRiesgo'], 'detalle' => null,
                        'tono' => $indicadores['estudiantesEnRiesgo'] > 0 ? 'alerta' : 'exito',
                        'ayuda' => 'Nota a la fecha bajo '.$nota($notaMinima).', 2 o más tareas vencidas sin entregar, o avance menor a 50 % al cerrar el curso.',
                        'ruta' => route('reportes.dashboard'), 'aria' => 'Estudiantes en riesgo: '.$indicadores['estudiantesEnRiesgo']],
                    ['etiqueta' => 'Promedio a la fecha', 'valor' => $nota($indicadores['promedio']) ?? 'Sin notas', 'detalle' => $indicadores['promedio'] !== null ? 'sobre 20' : null,
                        'ruta' => route('reportes.dashboard'), 'aria' => 'Promedio a la fecha: '.($nota($indicadores['promedio']) ?? 'sin notas')],
                ];
            @endphp
            @foreach ($indicadores as $indice => $indicador)
                @php
                    $tono = $indicador['tono'] ?? null;
                    $celda = 'relative flex h-full min-w-0 flex-col justify-between gap-2 rounded-xl border px-4 py-3.5 '.($tono === 'alerta' ? 'border-amber-200 bg-amber-50' : 'border-celeste bg-fondo/60');
                    $esEnlace = isset($indicador['ruta']);
                @endphp
                @if ($esEnlace)
                    <a href="{{ $indicador['ruta'] }}" wire:navigate wire:key="indicador-{{ $indice }}" aria-label="{{ $indicador['aria'] }}"
                        class="{{ $celda }} group transition hover:border-texto/30 hover:bg-fondo motion-reduce:transition-none {{ $enfoque }}">
                @else
                    <div class="{{ $celda }}" wire:key="indicador-{{ $indice }}">
                @endif
                    <p class="rotulo flex items-center gap-1 leading-tight text-[var(--muted)]">
                        <span>{{ $indicador['etiqueta'] }}</span>
                        @isset($indicador['ayuda'])
                            {{-- Ayuda: aparece al pasar el mouse y al enfocar con el teclado; el texto se anuncia con aria-describedby. --}}
                            <span class="group/ayuda relative inline-flex">
                                <button type="button" aria-label="Más información sobre {{ $indicador['etiqueta'] }}" aria-describedby="ayuda-indicador-{{ $indice }}"
                                    class="relative inline-flex h-4 w-4 items-center justify-center rounded-full text-[var(--muted)] transition hover:text-texto after:absolute after:-inset-3 after:content-[''] motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cielo">
                                    <x-icono nombre="info" class="h-3.5 w-3.5" />
                                </button>
                                <span id="ayuda-indicador-{{ $indice }}" role="tooltip"
                                    class="pointer-events-none invisible absolute left-0 top-full z-20 mt-1.5 w-40 rounded-lg bg-texto px-2.5 py-1.5 font-sans text-xs font-medium normal-case tracking-normal text-white opacity-0 shadow-lg transition group-focus-within/ayuda:visible group-focus-within/ayuda:opacity-100 group-hover/ayuda:visible group-hover/ayuda:opacity-100 motion-reduce:transition-none sm:left-auto sm:right-0">{{ $indicador['ayuda'] }}</span>
                            </span>
                        @endisset
                    </p>
                    <p class="flex flex-wrap items-baseline gap-x-1.5">
                        <span class="font-serif {{ is_string($indicador['valor']) && ! is_numeric(str_replace(',', '.', $indicador['valor'])) ? 'text-2xl' : 'text-[38px]' }} leading-none {{ $tono === 'alerta' ? 'text-amber-700' : 'text-texto' }}">{{ $indicador['valor'] }}</span>
                        @if ($indicador['detalle'])
                            <span class="text-xs text-[var(--muted)]">{{ $indicador['detalle'] }}</span>
                        @endif
                    </p>
                @if ($esEnlace)
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>
    </section>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(20rem,1fr)] lg:items-start">
        <div class="flex min-w-0 flex-col gap-5">

            {{-- Para hacer ahora --}}
            <section aria-labelledby="titulo-para-hacer" class="{{ $tarjeta }} relative overflow-hidden"
                wire:loading.class="opacity-60" wire:target="cursoPendientes">
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="titulo-para-hacer" class="{{ $tituloSeccion }}">
                            <span class="{{ $iconoSeccion }} bg-amber-100 text-amber-700" aria-hidden="true"><x-icono nombre="check-circulo" class="h-[18px] w-[18px]" /></span>
                            Para hacer ahora
                        </h2>
                        <p class="mt-1 text-[13px] text-slate-500">
                            @if ($pendientes['total'] > 0)
                                {{ $plural($pendientes['total'], 'entrega', 'entregas') }} en {{ $plural($pendientes['actividades'], 'actividad', 'actividades') }}, la más antigua primero. Cada grupo cuenta como 1.
                            @else
                                Entregas de tus estudiantes que esperan nota.
                            @endif
                        </p>
                    </div>
                    @if ($pendientes['masAntigua'])
                        <a href="{{ route('docente.por-calificar', ['tarea' => $pendientes['masAntigua']['tarea_id']]) }}" wire:navigate class="{{ $botonPrimario }}">Calificar la más antigua</a>
                    @endif
                </div>

                @if ($pendientes['porCurso']->count() > 1)
                    <div class="px-5 pb-3">
                        @if ($pendientes['porCurso']->count() <= \App\Livewire\Profesor\Panel::MAX_CHIPS_CURSO)
                            <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar por curso">
                                <button type="button" wire:click="$set('cursoPendientes', 0)" aria-pressed="{{ $cursoPendientes === 0 ? 'true' : 'false' }}"
                                    class="{{ $chip }} {{ $cursoPendientes === 0 ? $chipActivo : $chipInactivo }}">Todos {{ $pendientes['total'] }}</button>
                                @foreach ($pendientes['porCurso'] as $cursoId => $cantidad)
                                    <button type="button" wire:key="chip-pendientes-{{ $cursoId }}" wire:click="$set('cursoPendientes', {{ $cursoId }})" aria-pressed="{{ $cursoPendientes === $cursoId ? 'true' : 'false' }}"
                                        class="{{ $chip }} {{ $cursoPendientes === $cursoId ? $chipActivo : $chipInactivo }}">{{ $secciones->nombreVisible($cursoId) }} {{ $cantidad }}</button>
                                @endforeach
                            </div>
                        @else
                            <div class="max-w-sm">
                                <x-gestion.desplegable id="panel-curso-pendientes" etiqueta="Filtrar por curso" wire:model.live="cursoPendientes" :seleccionado="$cursoPendientes" class="min-h-11"
                                    :opciones="['0' => 'Todos los cursos ('.$pendientes['total'].')'] + $pendientes['porCurso']->mapWithKeys(fn ($cantidad, $cursoId) => [(string) $cursoId => $secciones->nombreVisible($cursoId).' ('.$cantidad.')'])->all()" />
                            </div>
                        @endif
                    </div>
                @endif

                @if ($cursos->isEmpty())
                    <x-panel-profesor.vacio icono="libro" titulo="Aún no tienes cursos asignados."
                        descripcion="Cuando el Supervisor te los asigne, aquí verás las entregas que esperan nota." class="border-t border-celeste px-5 py-4" />
                @elseif ($pendientes['filas']->isEmpty())
                    <x-panel-profesor.vacio icono="check-circulo" tono="bg-menta-fondo text-exito-oscuro" titulo="Estás al día."
                        descripcion="No tienes entregas por calificar." class="border-t border-celeste px-5 py-4" />
                @else
                    @if ($cursoPendientes)
                        @php $cursoElegido = $cursos->firstWhere('id', $cursoPendientes); @endphp
                        <div class="flex items-center gap-3 border-t border-celeste bg-fondo px-5 py-3.5">
                            <span class="min-w-0 flex-1">
                                <b class="text-[15px] font-semibold text-texto">{{ $secciones->nombreVisible($cursoPendientes) }}</b>
                                <span class="ml-2 text-[13px] text-slate-500">{{ $secciones->codigo($cursoPendientes) }}</span>
                            </span>
                            <span class="{{ $pastilla }} bg-amber-100 text-amber-800">{{ $pendientes['porCurso'][$cursoPendientes] ?? 0 }} por calificar</span>
                        </div>
                    @endif
                    <ul>
                        @foreach ($pendientes['filas'] as $actividad)
                            @php $colorCurso = $colores[$actividad['curso_id']] ?? \App\Services\Calendario\ColoresCursos::NEUTRO; @endphp
                            <li class="{{ $fila }} flex flex-col gap-2.5 border-l-[3px] sm:flex-row sm:items-center sm:gap-4" style="border-left-color: {{ $colorCurso }}" wire:key="pendiente-{{ $actividad['tarea_id'] }}">
                                <div class="min-w-0 max-w-prose flex-1">
                                    @unless ($cursoPendientes)
                                        <p class="flex min-w-0 items-center gap-1.5 text-[11px] font-bold uppercase tracking-wide" style="color: {{ $colorCurso }}">
                                            <span class="truncate">{{ $secciones->nombreVisible($actividad['curso_id']) }}</span>
                                        </p>
                                    @endunless
                                    <p class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <b class="break-words text-sm font-semibold text-texto">{{ $actividad['titulo'] }}</b>
                                        <span class="{{ $pastilla }} {{ $actividad['grupal'] ? 'bg-lavanda-fondo/40 text-lavanda-oscuro' : 'bg-cielo-claro text-azul-fondo' }} px-2 text-[11px]">{{ $actividad['grupal'] ? 'Grupal' : 'Individual' }}</span>
                                    </p>
                                    <p class="text-[13px] text-slate-500">
                                        {{ $plural($actividad['pendientes'], $actividad['grupal'] ? 'entrega de grupo' : 'entrega', $actividad['grupal'] ? 'entregas de grupo' : 'entregas') }} · la más antigua, {{ PanelProfesor::textoAntiguedad($actividad['mas_antigua']) }}
                                    </p>
                                </div>
                                <a href="{{ route('docente.por-calificar', ['tarea' => $actividad['tarea_id']]) }}" wire:navigate
                                    class="{{ $botonFila }} self-start sm:ml-auto sm:self-auto"
                                    aria-label="Calificar {{ $actividad['pendientes'] }} {{ $actividad['pendientes'] === 1 ? 'entrega' : 'entregas' }} de {{ $actividad['titulo'] }}">Calificar {{ $actividad['pendientes'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($pendientes['total'] > 0)
                    <a href="{{ route('docente.por-calificar') }}" wire:navigate class="{{ $enlacePie }}">
                        <span>{{ $pendientes['restantes'] > 0 ? 'Ver las '.$pendientes['restantes'].' restantes en Por calificar' : 'Abrir Por calificar con filtros y orden' }}</span>
                        <x-icono nombre="flecha-derecha" class="h-[18px] w-[18px] shrink-0" />
                    </a>
                @endif
            </section>

            {{-- Lo que se viene --}}
            <section aria-labelledby="titulo-se-viene" class="{{ $tarjeta }} relative overflow-hidden"
                wire:loading.class="opacity-60" wire:target="tipoProximo,cursoProximo">
                <div class="px-5 py-4">
                    <h2 id="titulo-se-viene" class="{{ $tituloSeccion }}">
                        <span class="{{ $iconoSeccion }} bg-cielo-claro text-azul-fondo" aria-hidden="true"><x-icono nombre="calendario" class="h-[18px] w-[18px]" /></span>
                        Lo que se viene
                    </h2>
                    <p class="mt-1 text-[13px] text-slate-500">Las {{ \App\Livewire\Profesor\Panel::MAX_PROXIMAS }} fechas más cercanas. Filtra para ver el resto.</p>
                </div>

                @if ($proximas['conteos']['todo'] > 0 || $tipoProximo !== 'todo' || $cursoProximo)
                    <div class="flex flex-col gap-2 px-5 pb-3">
                        <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar por tipo">
                            @foreach ($tiposProximos as $tipo => $etiqueta)
                                <button type="button" wire:key="chip-tipo-{{ $tipo }}" wire:click="$set('tipoProximo', '{{ $tipo }}')" aria-pressed="{{ $tipoProximo === $tipo ? 'true' : 'false' }}"
                                    class="{{ $chip }} {{ $tipoProximo === $tipo ? $chipActivo : $chipInactivo }}">{{ $etiqueta }} {{ $proximas['conteos'][$tipo] }}</button>
                            @endforeach
                        </div>
                        @if ($proximas['cursosConFechas']->count() > 1)
                            @if ($proximas['cursosConFechas']->count() <= \App\Livewire\Profesor\Panel::MAX_CHIPS_CURSO)
                                <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrar por curso">
                                    <button type="button" wire:click="$set('cursoProximo', 0)" aria-pressed="{{ $cursoProximo === 0 ? 'true' : 'false' }}"
                                        class="{{ $chip }} {{ $cursoProximo === 0 ? $chipActivo : $chipInactivo }}">Todos los cursos</button>
                                    @foreach ($proximas['cursosConFechas'] as $cursoId)
                                        <button type="button" wire:key="chip-proximo-{{ $cursoId }}" wire:click="$set('cursoProximo', {{ $cursoId }})" aria-pressed="{{ $cursoProximo === $cursoId ? 'true' : 'false' }}"
                                            class="{{ $chip }} {{ $cursoProximo === $cursoId ? $chipActivo : $chipInactivo }}">{{ $secciones->nombreVisible($cursoId) }}</button>
                                    @endforeach
                                </div>
                            @else
                                <div class="max-w-sm">
                                    <x-gestion.desplegable id="panel-curso-proximo" etiqueta="Filtrar por curso" wire:model.live="cursoProximo" :seleccionado="$cursoProximo" class="min-h-11"
                                        :opciones="['0' => 'Todos los cursos'] + $proximas['cursosConFechas']->mapWithKeys(fn ($cursoId) => [(string) $cursoId => $secciones->nombreVisible($cursoId)])->all()" />
                                </div>
                            @endif
                        @endif
                    </div>
                @endif

                @if ($proximas['filas']->isEmpty())
                    @if ($proximas['conteos']['todo'] > 0)
                        <x-panel-profesor.vacio icono="filtro" titulo="Nada en este filtro." descripcion="Elige otro tipo para ver las demás fechas." class="border-t border-celeste px-5 py-4" />
                    @else
                        <x-panel-profesor.vacio icono="calendario" titulo="Sin fechas próximas." class="border-t border-celeste px-5 py-4"
                            descripcion="No hay cierres ni evaluaciones en los próximos {{ PanelProfesor::HORIZONTE_DIAS }} días, ni semanas sin contenido en los próximos {{ PanelProfesor::DIAS_CONTENIDO }}." />
                    @endif
                @else
                    <ul>
                        @foreach ($proximas['filas'] as $item)
                            <li class="{{ $fila }} flex flex-wrap items-center gap-x-3.5 gap-y-2.5" wire:key="proxima-{{ $item['clave'] }}">
                                {{-- Fecha grande: día en serif y día de la semana en rótulo. --}}
                                <span class="w-10 shrink-0 text-center" aria-hidden="true">
                                    <span class="block font-serif text-[30px] leading-none text-texto">{{ $item['fecha']->day }}</span>
                                    <span class="rotulo mt-0.5 block text-[10px] text-[var(--muted)]">{{ $item['fecha']->locale('es')->isoFormat('ddd') }}</span>
                                </span>
                                <div class="min-w-0 max-w-prose flex-1 basis-48">
                                    <p class="truncate text-[11px] font-bold uppercase tracking-wide" style="color: {{ $colores[$item['curso_id']] ?? \App\Services\Calendario\ColoresCursos::NEUTRO }}">{{ $secciones->nombreVisible($item['curso_id']) }}</p>
                                    <p class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <span class="break-words text-sm font-semibold leading-snug text-texto">{{ $item['titulo'] }}</span>
                                        <span class="{{ $pastilla }} px-2 text-[11px] {{ $item['dias'] <= PanelProfesor::DIAS_ALERTA ? 'bg-amber-100 text-amber-800' : 'bg-celeste text-azul-oscuro' }}">{{ PanelProfesor::textoDias($item['dias'], $item['prefijo']) }}</span>
                                    </p>
                                </div>
                                <a href="{{ $item['url'] }}" wire:navigate class="{{ $botonFilaSecundario }} ml-12 sm:ml-auto">{{ $item['accion'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <a href="{{ route('evento-calendario.index') }}" wire:navigate class="{{ $enlacePie }}">
                    <span>{{ $proximas['restantes'] > 0 ? 'Ver las '.$proximas['restantes'].' restantes en el Calendario' : 'Ver todo en el Calendario' }}</span>
                    <x-icono nombre="flecha-derecha" class="h-[18px] w-[18px] shrink-0" />
                </a>
            </section>
        </div>

        {{-- Comunicados --}}
        <div class="min-w-0 lg:sticky lg:top-6">
            <aside aria-labelledby="titulo-comunicados" class="{{ $tarjeta }} relative flex flex-col p-4 sm:p-5 lg:max-h-[calc(100vh-8rem)]"
                wire:loading.class="opacity-60" wire:target="filtroComunicados,todosLosComunicados">
                <h2 id="titulo-comunicados" class="{{ $tituloSeccion }} mb-3">
                    <span class="{{ $iconoSeccion }} bg-lavanda-fondo/50 text-lavanda-oscuro" aria-hidden="true"><x-icono nombre="megafono" class="h-[18px] w-[18px]" /></span>
                    Comunicados
                </h2>

                @if ($comunicados['total'] === 0)
                    <x-panel-profesor.vacio icono="megafono" titulo="Sin comunicados." descripcion="Los avisos de la institución para profesores aparecerán aquí." />
                @else
                    <div class="mb-3.5 flex flex-wrap gap-2" role="group" aria-label="Filtrar comunicados">
                        @foreach (['todos' => ['Todos', $comunicados['total']], 'urgentes' => ['Urgentes', $comunicados['urgentes']], 'institucionales' => ['Institucionales', $comunicados['institucionales']]] as $filtro => [$etiqueta, $cantidad])
                            <button type="button" wire:key="chip-comunicados-{{ $filtro }}" wire:click="$set('filtroComunicados', '{{ $filtro }}')" aria-pressed="{{ $filtroComunicados === $filtro ? 'true' : 'false' }}"
                                class="{{ $chip }} {{ $filtroComunicados === $filtro ? $chipActivo : $chipInactivo }}">{{ $etiqueta }} {{ $cantidad }}</button>
                        @endforeach
                    </div>

                    <p class="mb-1.5 text-[13px] text-slate-500">Los más recientes</p>
                    <div class="-mx-1 min-h-0 overflow-y-auto px-1 lg:flex-1 {{ $todosLosComunicados ? 'max-h-[28rem]' : '' }}">
                        @forelse ($comunicados['lista'] as $comunicado)
                            @if ($comunicado->prioridad === 'urgente')
                                <div class="mb-1.5 rounded-xl border-l-4 border-coral-oscuro bg-coral-fondo/25 p-3 text-coral-oscuro" wire:key="comunicado-{{ $comunicado->id }}">
                                    <p class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wide">
                                        <x-icono nombre="alerta" class="h-4 w-4 shrink-0" />
                                        Urgente · {{ $comunicado->created_at->locale('es')->diffForHumans() }}
                                    </p>
                                    <p class="mb-0.5 mt-1 break-words text-sm font-semibold leading-snug text-texto">{{ $comunicado->titulo }}</p>
                                    <p class="whitespace-pre-line break-words text-[13px] leading-relaxed text-slate-700">{{ $comunicado->contenido }}</p>
                                </div>
                            @else
                                <details class="group border-t border-celeste first:border-t-0" wire:key="comunicado-{{ $comunicado->id }}">
                                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-3 rounded-lg py-2.5 [&::-webkit-details-marker]:hidden {{ $enfoque }}">
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-lavanda-oscuro" aria-hidden="true"></span>
                                        <span class="min-w-0 flex-1">
                                            <b class="block break-words text-sm font-semibold leading-snug text-texto">{{ $comunicado->titulo }}</b>
                                            <span class="text-xs text-slate-500">Institucional · {{ $comunicado->created_at->locale('es')->diffForHumans() }}</span>
                                        </span>
                                        <x-icono nombre="flecha-derecha" class="h-4 w-4 shrink-0 text-slate-500 transition-transform group-open:rotate-90 motion-reduce:transition-none" />
                                    </summary>
                                    <p class="mb-3 ml-5 whitespace-pre-line break-words text-sm leading-relaxed text-slate-600">{{ $comunicado->contenido }}</p>
                                </details>
                            @endif
                        @empty
                            <x-panel-profesor.vacio icono="megafono" class="py-2" :titulo="$filtroComunicados === 'urgentes' ? 'No hay comunicados urgentes.' : 'No hay comunicados institucionales.'" />
                        @endforelse
                    </div>

                    @php
                        $totalDelFiltro = match ($filtroComunicados) {
                            'urgentes' => $comunicados['urgentes'],
                            'institucionales' => $comunicados['institucionales'],
                            default => $comunicados['total'],
                        };
                    @endphp
                    @if ($todosLosComunicados || $totalDelFiltro > $comunicados['lista']->count())
                        <button type="button" wire:click="$toggle('todosLosComunicados')" aria-expanded="{{ $todosLosComunicados ? 'true' : 'false' }}"
                            class="mt-1.5 flex min-h-11 w-full items-center justify-between gap-3 border-t border-celeste text-left text-sm font-semibold text-azul-oscuro {{ $enfoque }}">
                            <span>{{ $todosLosComunicados ? 'Ver solo los más recientes' : 'Ver los '.$totalDelFiltro.' comunicados' }}</span>
                            <x-icono :nombre="$todosLosComunicados ? 'flecha-arriba' : 'flecha-abajo'" class="h-[18px] w-[18px] shrink-0" />
                        </button>
                    @endif
                @endif
            </aside>
        </div>
    </div>

    {{-- Mis cursos: promedio, avance y pendientes de cada curso, de un vistazo. --}}
    <section aria-labelledby="titulo-mis-cursos" class="{{ $tarjeta }} overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
            <div class="min-w-0">
                <h2 id="titulo-mis-cursos" class="{{ $tituloSeccion }}">
                    <span class="{{ $iconoSeccion }} bg-menta-fondo text-exito-oscuro" aria-hidden="true"><x-icono nombre="grafico" class="h-[18px] w-[18px]" /></span>
                    Mis cursos
                </h2>
                <p class="mt-1 text-[13px] text-slate-500">
                    Promedio, avance y entregas pendientes de cada curso.
                    @if ($restantesMisCursos > 0)
                        Mostrando los primeros {{ $misCursos->count() }}.
                    @endif
                </p>
            </div>
            <a href="{{ route('reportes.dashboard') }}" wire:navigate class="flex min-h-11 items-center gap-1.5 whitespace-nowrap text-sm font-semibold text-azul-oscuro hover:underline {{ $enfoque }}">
                {{ $restantesMisCursos > 0 ? 'Ver los '.$restantesMisCursos.' restantes en Reportes' : 'Ver reporte completo' }}
                <x-icono nombre="flecha-derecha" class="h-4 w-4" />
            </a>
        </div>

        @if ($misCursos->isEmpty())
            <x-panel-profesor.vacio icono="libro" titulo="Aún no tienes cursos asignados." class="border-t border-celeste px-5 py-4" />
        @else
            <div class="border-t border-celeste">
                {{-- Gráfico comparativo: mismos colores que Reportes. --}}
                <div class="px-5 py-5">
                    <p class="rotulo mb-3 text-[11px] text-[var(--muted)]">Promedio y avance por curso</p>
                    <div wire:ignore
                        x-data="{
                            init() {
                                new window.Chart(this.$refs.grafico, {
                                    type: 'bar',
                                    data: {
                                        labels: @js($misCursos->pluck('curso.nombre')),
                                        datasets: [
                                            { label: 'Promedio (0-20)', data: @js($misCursos->pluck('promedio')), backgroundColor: '#174F46', borderRadius: 4, maxBarThickness: 64 },
                                            { label: 'Avance (%)', data: @js($misCursos->pluck('avance')), backgroundColor: '#D69A42', borderRadius: 4, maxBarThickness: 64 },
                                        ],
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 13 } } } },
                                        scales: {
                                            x: { ticks: { font: { size: 13 } } },
                                            y: { beginAtZero: true, ticks: { font: { size: 12 } } },
                                        },
                                    },
                                });
                            },
                        }" class="h-72 sm:h-80">
                        <canvas x-ref="grafico" aria-label="Gráfico comparativo de promedio y avance por curso" role="img"></canvas>
                    </div>
                </div>

                {{-- Resumen por curso --}}
                <ul class="divide-y divide-celeste border-t border-celeste">
                    @foreach ($misCursos as $fila)
                        <li wire:key="mis-cursos-{{ $fila['curso']->id }}">
                            <a href="{{ route('cursos.show', $fila['curso']) }}" wire:navigate
                                class="grid grid-cols-[minmax(0,1fr)_72px_72px_104px] items-center gap-x-5 gap-y-2 border-l-[3px] px-5 py-3.5 transition hover:bg-fondo motion-reduce:transition-none sm:grid-cols-[minmax(0,1fr)_72px_72px_104px_7.5rem] {{ $enfoque }}"
                                style="border-left-color: {{ $fila['color'] }}">
                                <div class="col-span-full min-w-0 sm:col-span-1">
                                    <p class="truncate text-sm font-semibold text-texto">{{ $fila['curso']->nombre }}</p>
                                    <p class="text-xs text-slate-500">{{ $fila['curso']->codigo }} · {{ $plural($fila['inscritos'], 'estudiante', 'estudiantes') }}</p>
                                </div>
                                <div class="flex flex-col">
                                    <span class="rotulo text-[10px] text-[var(--muted)]">Avance</span>
                                    <span class="text-sm font-semibold text-texto">{{ $fila['avance'] }} %</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="rotulo text-[10px] text-[var(--muted)]">Promedio</span>
                                    <span class="text-sm font-semibold {{ $fila['promedio'] !== null && $fila['promedio'] < $notaMinima ? 'text-red-600' : 'text-texto' }}">{{ $nota($fila['promedio']) ?? '—' }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="rotulo whitespace-nowrap text-[10px] text-[var(--muted)]">Por calificar</span>
                                    <span class="text-sm font-semibold text-texto">{{ $fila['porCalificar'] }}</span>
                                </div>
                                <div class="col-span-full sm:col-span-1 sm:justify-self-end">
                                    @if ($fila['enRiesgo'] > 0)
                                        <span class="{{ $pastilla }} bg-amber-100 text-amber-800">{{ $plural($fila['enRiesgo'], 'en riesgo', 'en riesgo') }}</span>
                                    @else
                                        <span class="{{ $pastilla }} bg-menta-fondo text-exito-oscuro">Al día</span>
                                    @endif
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>
</div>
