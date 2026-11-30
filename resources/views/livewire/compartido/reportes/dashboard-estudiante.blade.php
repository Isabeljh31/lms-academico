@php
    $etiquetas = $filas->map(fn ($f) => $f['curso']->nombre)->values();
    $promediosTareas = $filas->map(fn ($f) => $f['promedio_tareas'] ?? 0)->values();
    $promediosQuizzes = $filas->map(fn ($f) => $f['promedio_quizzes'] ?? 0)->values();
    $avancePromedio = $filas->isNotEmpty() ? round($filas->avg('avance')) : null;
    $desaprobados = $filas->where('condicion', 'desaprobado')->count();
@endphp

<div class="pb-8">
    {{-- Mismo ancho (max-w-[1560px]) que las demás pantallas nuevas de Profesor y Estudiante. --}}
    <div class="mx-auto max-w-[1560px] space-y-6 px-4 sm:px-6 lg:px-10">
        <x-gestion.encabezado titulo="Mi progreso" descripcion="Tus promedios por curso, combinando tareas y quizzes." />

        @if ($filas->isEmpty())
            <x-gestion.vacio icono="grafico" titulo="Todavía no estás inscrito en ningún curso"
                descripcion="Cuando te matricules en un curso, aquí verás tu progreso, tus notas y tu avance." />
        @else
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <x-gestion.indicador etiqueta="Cursos" :valor="$filas->count()" icono="libro" />
                <x-gestion.indicador etiqueta="Promedio general" :valor="$promedioGeneral ?? '—'" icono="lista" tono="exito"
                    detalle="Ponderado por rubros: así se calcula tu nota final." />
                <x-gestion.indicador etiqueta="Avance promedio" :valor="$avancePromedio !== null ? $avancePromedio.' %' : '—'" icono="grafico" tono="cafe" />
                <x-gestion.indicador etiqueta="Cursos desaprobados" :valor="$desaprobados" icono="alerta" :tono="$desaprobados > 0 ? 'alerta' : 'exito'"
                    :detalle="'Nota final por debajo de la mínima aprobatoria ('.$notaMinima.')'" />
            </div>

            <x-gestion.tarjeta titulo="Comparativo por curso" descripcion="Promedio de tareas y quizzes de práctica; son de práctica y no se suman a tu nota final.">
                <div wire:ignore
                    x-data="{
                        init() {
                            new window.Chart(this.$refs.grafico, {
                                type: 'bar',
                                data: {
                                    labels: @js($etiquetas),
                                    datasets: [
                                        { label: 'Promedio tareas', data: @js($promediosTareas), backgroundColor: '#174F46' },
                                        { label: 'Promedio quizzes', data: @js($promediosQuizzes), backgroundColor: '#D69A42' },
                                    ],
                                },
                                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 20 } } },
                            });
                        },
                    }" class="h-64"
                >
                    <canvas x-ref="grafico" aria-label="Gráfico comparativo por curso" role="img"></canvas>
                </div>
            </x-gestion.tarjeta>

            <div class="space-y-3">
                @foreach ($filas as $fila)
                    <div class="bg-white dark:bg-azul-superficie-oscura rounded-xl border border-celeste dark:border-azul-borde-oscuro shadow-sm dark:shadow-none overflow-hidden"
                        wire:key="curso-{{ $fila['curso']->id }}" x-data="{ abierto: false }">
                        {{-- Colapsada: promedio y boleta, siempre visibles --}}
                        <button type="button" @click="abierto = ! abierto" class="w-full flex items-center justify-between gap-4 p-5 text-left">
                            <div class="flex items-center gap-4 min-w-0">
                                <x-icono nombre="flecha-abajo" class="h-4 w-4 shrink-0 text-slate-400 transition-transform" x-bind:class="abierto ? 'rotate-180' : ''" />
                                <div class="min-w-0">
                                    <h2 class="font-semibold text-texto dark:text-slate-100 truncate">{{ $fila['curso']->nombre }}</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ count($fila['tareas']) }} tareas - {{ count($fila['quizzes']) }} quizzes - {{ $fila['avance'] }}% de avance</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 shrink-0">
                                <div class="text-right">
                                    <p class="text-xl font-bold {{ $fila['condicion'] === 'desaprobado' ? 'text-red-600 dark:text-red-400' : 'text-texto dark:text-slate-100' }}">{{ $fila['nota_rubros'] ?? '—' }}</p>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ $fila['condicion'] === 'en_curso' ? 'nota acumulada' : 'nota final' }}</p>
                                </div>
                                <a href="{{ route('reportes.boleta', $fila['curso']) }}" target="_blank" @click.stop
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-azul-oscuro dark:text-azul-fondo hover:underline">
                                    <x-icono nombre="descargar" class="h-4 w-4" /> Boleta PDF
                                </a>
                            </div>
                        </button>

                        {{-- Expandida: tabla real, no badges sueltos --}}
                        <div x-show="abierto" x-transition class="border-t border-celeste dark:border-azul-borde-oscuro">
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="text-left text-xs text-slate-400 uppercase">
                                            <th class="px-5 py-2 font-medium">Evaluación</th>
                                            <th class="px-5 py-2 font-medium">Peso</th>
                                            <th class="px-5 py-2 font-medium">Nota</th>
                                            <th class="px-5 py-2 font-medium">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-celeste dark:divide-azul-borde-oscuro">
                                        @foreach ($fila['tareas'] as $tarea)
                                            <tr>
                                                <td class="px-5 py-2 text-slate-700 dark:text-slate-200">{{ $tarea['titulo'] }}</td>
                                                <td class="px-5 py-2 text-slate-500 dark:text-slate-400">{{ $tarea['peso'] }}</td>
                                                <td class="px-5 py-2 text-slate-700 dark:text-slate-200">{{ $tarea['nota'] ?? '—' }}</td>
                                                <td class="px-5 py-2"><x-badge-estado :estado="$tarea['estado']" /></td>
                                            </tr>
                                        @endforeach
                                        @foreach ($fila['quizzes'] as $quiz)
                                            <tr>
                                                <td class="px-5 py-2 text-slate-700 dark:text-slate-200">{{ $quiz['tema'] }}</td>
                                                <td class="px-5 py-2 text-slate-500 dark:text-slate-400">—</td>
                                                <td class="px-5 py-2 text-slate-700 dark:text-slate-200">{{ $quiz['puntaje'] ?? '—' }}</td>
                                                <td class="px-5 py-2"><x-badge-estado :estado="$quiz['puntaje'] !== null ? 'calificado' : 'pendiente'" /></td>
                                            </tr>
                                        @endforeach
                                        @if (empty($fila['tareas']) && empty($fila['quizzes']))
                                            <tr>
                                                <td colspan="4" class="px-5 py-4 text-center text-slate-400">Este curso todavía no tiene tareas ni quizzes.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
