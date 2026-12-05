<div class="pb-8 pt-4">
    <div class="mx-auto max-w-[1560px] space-y-6 px-4 sm:px-6 lg:px-10">

        <x-gestion.encabezado titulo="Comunicados institucionales" icono="megafono"
            descripcion="Avisos oficiales para estudiantes, profesores o ambos. Se muestran en su panel y se notifican al publicarse.">
            <x-gestion.boton :icono="$mostrarFormulario ? 'cerrar' : 'mas'" wire:click="$toggle('mostrarFormulario')">
                {{ $mostrarFormulario ? 'Cerrar formulario' : 'Nuevo comunicado' }}
            </x-gestion.boton>
        </x-gestion.encabezado>

        <x-gestion.alertas />

        @if ($mostrarFormulario)
            <x-gestion.tarjeta titulo="Nuevo comunicado">
                <form wire:submit="crearComunicado" class="space-y-4">
                    <x-gestion.campo etiqueta="Título" nombre="titulo" requerido>
                        <x-gestion.control id="titulo" wire:model="titulo" placeholder="Cierre de actas del ciclo" />
                    </x-gestion.campo>
                    <x-gestion.campo etiqueta="Contenido" nombre="contenido" requerido>
                        <x-gestion.control tipo="textarea" id="contenido" rows="4" wire:model="contenido" />
                    </x-gestion.campo>
                    <x-gestion.campo etiqueta="Imagen (opcional)" nombre="imagen" ayuda="PNG, JPG, GIF o WEBP de hasta 10 MB.">
                        @if ($imagen)
                            <img src="{{ $imagen->temporaryUrl() }}" alt="" class="mb-2 h-24 rounded-lg object-cover">
                        @endif
                        <input wire:model="imagen" id="imagen" type="file" accept="image/png,image/jpeg,image/gif,image/webp"
                            class="block w-full text-sm text-stone-600 file:mr-4 file:rounded-lg file:border-0 file:bg-menta-oscuro file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-white dark:text-stone-300">
                    </x-gestion.campo>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <x-gestion.campo etiqueta="Destinatarios" nombre="destinatario" requerido>
                            <x-gestion.control tipo="select" id="destinatario" wire:model="destinatario">
                                <option value="todos">Estudiantes y profesores</option>
                                <option value="estudiantes">Solo estudiantes</option>
                                <option value="profesores">Solo profesores</option>
                            </x-gestion.control>
                        </x-gestion.campo>
                        <x-gestion.campo etiqueta="Prioridad" nombre="prioridad" requerido>
                            <x-gestion.control tipo="select" id="prioridad" wire:model="prioridad">
                                <option value="informativo">Informativo</option>
                                <option value="urgente">Urgente</option>
                            </x-gestion.control>
                        </x-gestion.campo>
                        <x-gestion.campo etiqueta="Publicar el" nombre="publicarEn" ayuda="Vacío = publicar ahora.">
                            <x-gestion.control id="publicarEn" type="datetime-local" wire:model="publicarEn" />
                        </x-gestion.campo>
                        <x-gestion.campo etiqueta="Sede (opcional)" nombre="sedeId" ayuda="Vacío = todas las sedes.">
                            <x-gestion.control tipo="select" id="sedeId" wire:model.live="sedeId">
                                <option value="">Todas las sedes</option>
                                @foreach ($opcionesSede as $id => $nombre)
                                    <option value="{{ $id }}">{{ $nombre }}</option>
                                @endforeach
                            </x-gestion.control>
                        </x-gestion.campo>
                        <x-gestion.campo etiqueta="Facultad (opcional)" nombre="facultadId" ayuda="Vacío = todas las facultades.">
                            <x-gestion.control tipo="select" id="facultadId" wire:model="facultadId">
                                <option value="">Todas las facultades</option>
                                @foreach ($opcionesFacultad as $id => $nombre)
                                    <option value="{{ $id }}">{{ $nombre }}</option>
                                @endforeach
                            </x-gestion.control>
                        </x-gestion.campo>
                    </div>
                    <div class="flex justify-end gap-2">
                        <x-gestion.boton variante="secundario" wire:click="$set('mostrarFormulario', false)">Cancelar</x-gestion.boton>
                        <x-gestion.boton type="submit" icono="megafono">Publicar comunicado</x-gestion.boton>
                    </div>
                </form>
            </x-gestion.tarjeta>
        @endif

        @if ($comunicados->isEmpty())
            <x-gestion.vacio icono="megafono" titulo="Aún no hay comunicados" descripcion="Redacta el primero con el botón Nuevo comunicado." />
        @else
            <div class="space-y-3">
                @foreach ($comunicados as $com)
                    @php
                        $etiquetaDestino = ['todos' => 'Estudiantes y profesores', 'estudiantes' => 'Estudiantes', 'profesores' => 'Profesores'][$com->destinatario] ?? $com->destinatario;
                    @endphp
                    <x-gestion.tarjeta wire:key="com-{{ $com->id }}" class="{{ $com->activo ? '' : 'opacity-70' }}">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    @if ($com->prioridad === 'urgente')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 font-semibold text-red-700 dark:bg-red-950/40 dark:text-red-300"><x-icono nombre="alerta" class="h-3 w-3" /> Urgente</span>
                                    @endif
                                    <span class="rounded-full bg-arena-claro px-2 py-0.5 text-stone-600 dark:bg-stone-700 dark:text-stone-300">{{ $etiquetaDestino }}</span>
                                    @if ($com->facultad)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-menta-fondo px-2 py-0.5 text-menta-oscuro dark:bg-stone-700 dark:text-menta-base"><x-icono nombre="base-datos" class="h-3 w-3" /> {{ $com->facultad->nombre }}</span>
                                    @elseif ($com->sede)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-menta-fondo px-2 py-0.5 text-menta-oscuro dark:bg-stone-700 dark:text-menta-base"><x-icono nombre="base-datos" class="h-3 w-3" /> {{ $com->sede->nombre }}</span>
                                    @endif
                                    @if (! $com->activo)
                                        <span class="rounded-full bg-arena-medio px-2 py-0.5 text-stone-700">Inactivo</span>
                                    @elseif (! $com->estaPublicado())
                                        <span class="inline-flex items-center gap-1 rounded-full bg-arena-claro px-2 py-0.5 text-terracota-oscuro"><x-icono nombre="reloj" class="h-3 w-3" /> Programado {{ $com->publicar_en->formatoFechaHora() }}</span>
                                    @else
                                        <span class="rounded-full bg-exito-base/15 px-2 py-0.5 text-exito-oscuro">Publicado</span>
                                    @endif
                                </div>
                                <h3 class="font-semibold text-stone-800 dark:text-stone-100">{{ $com->titulo }}</h3>
                                @if ($com->imagenUrl())
                                    <img src="{{ $com->imagenUrl() }}" alt="" class="h-20 rounded-lg object-cover">
                                @endif
                                <p class="whitespace-pre-line text-sm text-stone-600 dark:text-stone-300">{{ \Illuminate\Support\Str::limit($com->contenido, 200) }}</p>
                                <a href="{{ route('comunicados.show', $com) }}" wire:navigate class="text-xs font-semibold text-menta-oscuro hover:underline dark:text-menta-base">Ver detalle completo</a>
                                <p class="text-xs text-stone-500">{{ $com->autor?->name }} - {{ $com->created_at->formatoFechaHora() }}</p>
                            </div>
                            <div class="flex shrink-0 gap-1">
                                <x-gestion.boton variante="fantasma" tamano="sm" :icono="$com->activo ? 'ojo-tachado' : 'ojo'" wire:click="toggleActivo({{ $com->id }})">
                                    {{ $com->activo ? 'Desactivar' : 'Activar' }}
                                </x-gestion.boton>
                                <x-gestion.boton variante="fantasma-peligro" tamano="sm" icono="papelera" wire:click="eliminar({{ $com->id }})"
                                    wire:confirm="¿Eliminar el comunicado {{ $com->titulo }}? Esta acción no se puede deshacer.">Eliminar</x-gestion.boton>
                            </div>
                        </div>
                    </x-gestion.tarjeta>
                @endforeach
            </div>
            <div>{{ $comunicados->links() }}</div>
        @endif
    </div>
</div>
