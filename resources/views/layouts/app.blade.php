{{-- Profesor o Estudiante "puros": layout con barra superior (ver PanelProfesorLayout::usaLayoutCompartido).
     Supervisor y cuentas con más de un rol conservan el layout de barra lateral, sin cambios. --}}
@if (\App\View\Components\PanelProfesorLayout::usaLayoutCompartido(auth()->user()))
@include('layouts.panel-profesor')
@else
@php
    $rol = auth()->user()->getRoleNames()->first();
    $esEstudiante = $rol === 'estudiante';
    $esAdmin = $rol === 'supervisor';

    // Sistema de color por rol (ver ARQUITECTURA.md):
    // - Estudiante y Profesor comparten una sola paleta azul "LearnUp".
    // - Supervisor conserva su propio acento (pendiente definir su tono final).
    //
    // Las clases dark:* van asociadas a variables cromáticas semánticas
    // (azul-fondo-oscuro, azul-superficie-oscura, etc. para Estudiante/Profesor;
    // stone-800 / stone-900 para Supervisor).
    $acentos = [
        'estudiante' => [
            'activo' => 'bg-celeste/40 text-azul-oscuro font-semibold dark:bg-azul-oscuro/40 dark:text-cielo',
        ],
        'profesor' => [
            'activo' => 'bg-celeste/40 text-azul-oscuro font-semibold dark:bg-azul-oscuro/40 dark:text-cielo',
        ],
        'supervisor' => [
            // Fondo tenue + texto en el acento (índigo): se nota a simple vista sin un borde
            // que no combina con las esquinas redondeadas de la píldora.
            'activo' => 'bg-menta-fondo text-menta-oscuro font-bold dark:bg-menta-oscuro/25 dark:text-menta-base',
        ],
    ];
    $acento = $acentos[$rol] ?? $acentos['estudiante'];

    // Cromática estructural: fondo, superficies, bordes y tipografías
    // según el rol activo.
    $cromaBody = $esAdmin ? 'bg-arena-claro text-stone-900 dark:bg-stone-900 dark:text-stone-100' : 'bg-celeste/20 text-texto dark:bg-azul-fondo-oscuro dark:text-slate-100';
    $cromaSuperficie = $esAdmin ? 'bg-white dark:bg-stone-800' : 'bg-white dark:bg-azul-superficie-oscura';
    $cromaBorde = $esAdmin ? 'border-arena-medio dark:border-stone-700' : 'border-celeste dark:border-azul-borde-oscuro';
    $cromaLogo = $esAdmin ? 'text-menta-oscuro dark:text-menta-base' : 'text-azul-oscuro dark:text-cielo';
    $cromaTitulo = $esAdmin ? 'text-stone-800 dark:text-stone-100' : 'text-texto dark:text-slate-100';
    // hover:bg-white (no arena-claro): el fondo del sidebar ya es arena-claro, así que ese hover
    // antes no se notaba.
    $cromaNavInactivo = $esAdmin ? 'text-stone-600 dark:text-stone-300 hover:bg-white dark:hover:bg-stone-800' : 'text-slate-600 dark:text-slate-300 hover:bg-celeste/30 dark:hover:bg-azul-borde-oscuro';
    $cromaIconoMenu = $esAdmin ? 'text-stone-500 dark:text-stone-400' : 'text-slate-500 dark:text-slate-400';
    $cromaNombreUsuario = $esAdmin ? 'text-stone-700 dark:text-stone-200' : 'text-slate-700 dark:text-slate-200';
    $avatarFallbackColor = $esAdmin ? '2E3A6E' : '2F5A78';

    $menu = [
        ['ruta' => 'dashboard', 'etiqueta' => 'Dashboard', 'icono' => 'inicio', 'visible' => true],
        ['ruta' => 'cursos.index', 'etiqueta' => 'Cursos', 'icono' => 'libro', 'visible' => true],
        ['ruta' => 'mensajeria.selector', 'etiqueta' => 'Mensajería', 'icono' => 'usuarios', 'visible' => $rol !== 'supervisor'],
        ['ruta' => 'profesor.por-calificar', 'etiqueta' => 'Por Calificar', 'icono' => 'tarea', 'visible' => $rol === 'profesor'],
        ['ruta' => 'supervisor.estudiantes.index', 'etiqueta' => 'Estudiantes', 'icono' => 'usuarios', 'visible' => $rol === 'supervisor', 'seccion' => 'Académico'],
        ['ruta' => 'supervisor.profesores.index', 'etiqueta' => 'Profesores', 'icono' => 'birrete', 'visible' => $rol === 'supervisor', 'seccion' => 'Académico'],
        ['ruta' => 'supervisor.comunicados.index', 'etiqueta' => 'Comunicados', 'icono' => 'megafono', 'visible' => $rol === 'supervisor', 'seccion' => 'Académico'],
        // Rutas de José (sin renombrar, para no tocar su funcionalidad): reprogramación de clases y sedes/salones/facultades.
        ['ruta' => 'admin.solicitudes-cambio-clase.index', 'etiqueta' => 'Reprogramaciones', 'icono' => 'calendario', 'visible' => $rol === 'supervisor', 'seccion' => 'Operación'],
        ['ruta' => 'admin.sedes-salones.index', 'etiqueta' => 'Sedes, salones y facultades', 'icono' => 'base-datos', 'visible' => $rol === 'supervisor', 'seccion' => 'Operación'],
        ['ruta' => 'supervisor.riesgo-abandono', 'etiqueta' => 'Riesgo de abandono', 'icono' => 'alerta', 'visible' => $rol === 'supervisor', 'seccion' => 'Plataforma'],
        ['ruta' => 'supervisor.integraciones', 'etiqueta' => 'Integración API', 'icono' => 'enlace', 'visible' => $rol === 'supervisor', 'seccion' => 'Plataforma'],
        ['ruta' => 'supervisor.configuracion', 'etiqueta' => 'Configuración', 'icono' => 'engranaje', 'visible' => $rol === 'supervisor', 'seccion' => 'Plataforma'],
        ['ruta' => 'supervisor.auditoria', 'etiqueta' => 'Auditoría', 'icono' => 'escudo', 'visible' => $rol === 'supervisor', 'seccion' => 'Plataforma'],
        ['ruta' => 'mis-calificaciones', 'etiqueta' => 'Mis Calificaciones', 'icono' => 'lista', 'visible' => $rol === 'estudiante'],
        ['ruta' => 'evento-calendario.index', 'etiqueta' => 'Calendario', 'icono' => 'calendario', 'visible' => true],
        ['ruta' => 'notificaciones.index', 'etiqueta' => 'Notificaciones', 'icono' => 'campana', 'visible' => true],
        ['ruta' => 'reportes.dashboard', 'etiqueta' => 'Reportes', 'icono' => 'grafico', 'visible' => true],
        ['ruta' => 'bot.propuestas', 'etiqueta' => 'Propuestas del bot', 'icono' => 'bombilla', 'visible' => $rol === 'estudiante'],
        ['ruta' => 'bot.resumen', 'etiqueta' => 'Resumen del bot', 'icono' => 'chat', 'visible' => $rol === 'profesor'],
    ];

    // ¿La ruta actual pertenece a este ítem? No solo su propia ruta ("...estudiantes.index"),
    // también sus sub-rutas (".show", ".importar"...), para que la ficha de un estudiante puntual
    // siga marcando "Estudiantes" activo y con su migaja de pan. Solo se ensancha cuando la ruta
    // del ítem termina en ".index": las demás (p. ej. "supervisor.auditoria", de un solo nivel)
    // no tienen sub-rutas y ensancharlas con beforeLast('.') las confundiría con otro ítem del
    // mismo prefijo (p. ej. "supervisor.*" marcaría activo todo el menú de Supervisor a la vez).
    $rutaDelItem = function (array $item) {
        if (! $item['visible']) {
            return false;
        }

        if (request()->routeIs($item['ruta'])) {
            return true;
        }

        return \Illuminate\Support\Str::endsWith($item['ruta'], '.index')
            && request()->routeIs(\Illuminate\Support\Str::beforeLast($item['ruta'], '.index').'.*');
    };

    // Migaja de pan en la barra superior (Supervisor): sección + pantalla actual, tomado
    // del mismo $menu que arma el sidebar, sin que cada pantalla tenga que declararla.
    $itemActivo = collect($menu)->first($rutaDelItem);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="lg:overflow-hidden">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600{{ $esAdmin ? '|plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500' : '' }}&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    {{-- lg:overflow-hidden: en escritorio solo <main> debe hacer scroll (ver arriba); sin esto, algunas
         pantallas con contenido alto dejan un remanente de scroll fantasma a nivel de documento que
         desplaza toda la página (barra lateral incluida) y se ve como una segunda barra de scroll. --}}
    <body class="{{ $esAdmin ? 'tema-supervisor ' : '' }}font-sans antialiased {{ $cromaBody }} lg:overflow-hidden">
        <div x-data="{ sidebarAbierto: false }" class="lg:flex lg:h-screen lg:overflow-hidden">
            <div x-show="sidebarAbierto" x-cloak @click="sidebarAbierto = false"
                class="fixed inset-0 z-30 bg-stone-900/50 lg:hidden"></div>

            <aside
                :class="sidebarAbierto ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-40 w-64 transform {{ $esAdmin ? 'bg-arena-claro dark:bg-stone-800' : $cromaSuperficie }} border-r {{ $cromaBorde }} transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 lg:flex lg:flex-col lg:shrink-0"
            >
                <div class="flex items-center gap-2 px-6 {{ $esAdmin ? 'h-20' : 'h-16' }} border-b {{ $cromaBorde }}">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2">
                        <x-application-logo class="h-8 w-auto fill-current {{ $cromaLogo }}" />
                        <span class="font-semibold {{ $cromaTitulo }}">{{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</span>
                    </a>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @php $seccionAnterior = null; @endphp
                    @foreach ($menu as $item)
                        @continue(! $item['visible'])
                        @php $seccion = $item['seccion'] ?? null; @endphp
                        @if ($seccion !== $seccionAnterior && $seccion !== null)
                            <p class="mt-[18px] mb-1.5 px-3 text-[11px] font-bold uppercase tracking-[0.08em] {{ $cromaIconoMenu }}">{{ $seccion }}</p>
                        @endif
                        @php $seccionAnterior = $seccion; @endphp
                        @php $activo = $rutaDelItem($item); @endphp
                        <a href="{{ route($item['ruta']) }}" wire:navigate
                            class="flex min-h-11 items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors motion-reduce:transition-none
                                {{ $activo ? $acento['activo'] : $cromaNavInactivo }}">
                            <x-icono :nombre="$item['icono']" class="h-5 w-5 shrink-0" />
                            {{ $item['etiqueta'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="px-3 py-4 border-t {{ $cromaBorde }}">
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 {{ ! $esAdmin ? 'text-xs font-bold bg-celeste text-azul-oscuro dark:bg-azul-oscuro dark:text-white' : 'rotulo bg-white text-stone-600 ring-1 ring-arena-medio dark:bg-stone-900 dark:text-stone-300' }}">
                        {{ ucfirst($rol) }}
                    </span>
                </div>
            </aside>

            <div class="flex-1 flex flex-col min-w-0 lg:overflow-hidden">
                {{-- shrink-0: sin esto, en páginas cuyo contenido es más alto que
                     la pantalla, flexbox encoge esta barra junto con el resto en
                     vez de dejarla fija en 64px y hacer scroll solo en <main>. --}}
                {{-- lg:static: en escritorio <main> ya tiene su propio scroll (ver arriba), así que esta
                     barra no necesita "sticky" ahí; dejarlo activo igual provoca que el navegador reserve
                     scroll extra en el documento cuando el contenido de <main> es más alto que la pantalla. --}}
                <header class="sticky top-0 lg:static z-20 flex {{ $esAdmin ? 'h-20' : 'h-16' }} shrink-0 items-center gap-4 border-b {{ $cromaBorde }} {{ $cromaSuperficie }} px-4 sm:px-6">
                    <button @click="sidebarAbierto = true" class="lg:hidden {{ $cromaIconoMenu }}">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="flex-1">
                        @if ($esAdmin && $itemActivo)
                            <div class="flex items-center gap-2 text-sm text-stone-500 dark:text-stone-400">
                                @if ($itemActivo['seccion'] ?? null)
                                    <span>{{ $itemActivo['seccion'] }}</span>
                                    <x-icono nombre="flecha-derecha" class="h-3.5 w-3.5" />
                                @endif
                                <span class="font-bold {{ $cromaTitulo }}">{{ $itemActivo['etiqueta'] }}</span>
                            </div>
                        @elseif (isset($header))
                            <div class="font-semibold {{ $cromaTitulo }}">{{ $header }}</div>
                        @endif
                    </div>

                    <livewire:compartido.notificaciones.campanita />

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 focus:outline-none">
                                <img
                                    src="{{ auth()->user()->fotoUrl($avatarFallbackColor) }}"
                                    class="h-8 w-8 rounded-full object-cover"
                                    alt="{{ auth()->user()->name }}"
                                    x-data="{{ json_encode(['name' => auth()->user()->name]) }}"
                                    x-on:profile-updated.window="if ($event.detail.avatar_url) $el.src = $event.detail.avatar_url"
                                >
                                <span class="hidden sm:block text-sm font-medium {{ $cromaNombreUsuario }}" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></span>
                                <x-icono nombre="flecha-abajo" class="h-4 w-4 {{ $cromaIconoMenu }} transition-transform duration-200" x-bind:class="{ 'rotate-180': open }" />
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile')" wire:navigate class="flex items-center gap-2">
                                <x-icono nombre="persona" class="h-[18px] w-[18px] shrink-0" />
                                {{ __('Perfil') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link href="#" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center gap-2 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                                    <x-icono nombre="flecha-derecha" class="h-[18px] w-[18px] shrink-0" />
                                    {{ __('Cerrar sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </header>

                <main class="flex-1 lg:overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <livewire:bot-sugerencias.widget />
    </body>
</html>
@endif
