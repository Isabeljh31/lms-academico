<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|fraunces:600,600i&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @keyframes fadeUp { from { opacity: 0; transform: translateY(26px) } to { opacity: 1; transform: none } }
            @keyframes ringPulse { 0%, 100% { transform: scale(1); opacity: 1 } 50% { transform: scale(1.045); opacity: .55 } }
            @keyframes floaty { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(-14px) } }
            @keyframes sweep { from { background-size: 0% .13em } to { background-size: 100% .13em } }
            @keyframes dot { 0%, 100% { opacity: 1; transform: scale(1) } 50% { opacity: .4; transform: scale(.7) } }
            @keyframes bob { 0%, 100% { transform: translateY(-2px) } 50% { transform: translateY(5px) } }
            @keyframes spin { to { transform: rotate(360deg) } }
            @keyframes reveal { from { opacity: 0; transform: translateY(40px) scale(.97) } to { opacity: 1; transform: none } }
            .fu { animation: fadeUp .9s cubic-bezier(.2, .7, .2, 1) both }
            .d1 { animation-delay: .1s } .d2 { animation-delay: .25s } .d3 { animation-delay: .42s } .d4 { animation-delay: .6s }
            .deco-ring { animation: ringPulse 7s ease-in-out infinite }
            .spin-slow { animation: spin 90s linear infinite }
            .chip-in { animation: floaty 7s ease-in-out infinite }
            .hl { background: linear-gradient(var(--mostaza), var(--mostaza)) no-repeat 0 96%/0% .13em; animation: sweep 1.1s .9s ease-out forwards; color: var(--mostaza-suave); font-family: 'Fraunces', Georgia, 'Times New Roman', serif; font-style: italic; font-weight: 600; font-size: 1.05em; letter-spacing: -0.02em }
            .dot-pulse { animation: dot 2s ease-in-out infinite }
            .bob { animation: bob 1.8s ease-in-out infinite }
            .btn-login { transition: transform .2s ease, background .2s ease; animation: btnPulse 3.2s ease-out infinite }
            @keyframes btnPulse { 0% { box-shadow: 0 6px 16px rgba(214,154,66,.38), 0 0 0 0 rgba(214,154,66,.55) } 70% { box-shadow: 0 6px 16px rgba(214,154,66,.38), 0 0 0 14px rgba(214,154,66,0) } 100% { box-shadow: 0 6px 16px rgba(214,154,66,.38), 0 0 0 0 rgba(214,154,66,0) } }
            .btn-login:hover { transform: translateY(-2px) }
            .btn-login:active { transform: translateY(0) }
            .arr { transition: transform .2s ease }
            .btn-login:hover .arr { transform: translateX(4px) }
            .cue { transition: background .2s, border-color .2s }
            .cue:hover { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.7) }
            .fcard { position: relative; overflow: hidden; transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease }
            .fcard:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(15,61,54,.12); border-color: #C9D7D0 }
            .ftile { transition: background .28s ease, color .28s ease, transform .28s ease }
            .fcard:hover .ftile { background: var(--p900) !important; color: #FFFFFF !important; transform: rotate(-6deg) scale(1.07) }
            .fbar { position: absolute; left: 0; right: 0; bottom: 0; height: 4px; background: var(--mostaza); transform: scaleX(0); transform-origin: left; transition: transform .4s ease }
            .fcard:hover .fbar { transform: scaleX(1) }
            @supports (animation-timeline: view()) { .reveal { animation: reveal linear both; animation-timeline: view(); animation-range: entry 0% entry 50% } }
            @media (max-width: 1200px) { .chip-wrap { display: none } }
            @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important } }
        </style>
    </head>
    <body class="tema-profesor antialiased" style="margin: 0; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--ink); background: var(--mint)">
        <div style="min-height: 100vh; display: flex; flex-direction: column">

            {{-- Encabezado --}}
            <header style="position: relative; z-index: 3; background: #FFFFFF; border-bottom: 1px solid var(--sec2)">
                <div style="max-width: 1360px; margin: 0 auto; box-sizing: border-box; min-height: 80px; padding: 8px clamp(20px, 4vw, 48px); display: flex; align-items: center; justify-content: space-between; gap: 16px">
                    <a href="/" wire:navigate style="display: flex; align-items: center; gap: 12px">
                        <x-application-logo class="h-9 w-auto fill-current" style="color: var(--p800)" />
                        <span style="font-size: 24px; font-weight: 800; letter-spacing: -0.03em; color: var(--p800)">{{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</span>
                    </a>

                    @if (Route::has('login'))
                        <livewire:welcome.navigation />
                    @endif
                </div>
            </header>

            {{-- Hero de borde a borde --}}
            <section id="hero" style="position: relative; overflow: hidden; background: var(--p900); min-height: 640px; box-sizing: border-box; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 88px clamp(20px, 4vw, 48px) 150px; text-align: center">

                <div aria-hidden="true" style="position: absolute; inset: 0; background: radial-gradient(900px 520px at 12% 0%, rgba(243,241,235,0.12), transparent 62%), radial-gradient(760px 520px at 100% 100%, rgba(214,154,66,0.16), transparent 62%); pointer-events: none"></div>
                <div id="glow" aria-hidden="true" style="position: absolute; width: 560px; height: 560px; border-radius: 999px; background: radial-gradient(circle, rgba(214,154,66,0.26), transparent 66%); transform: translate(-50%, -50%); pointer-events: none; transition: left .45s ease-out, top .45s ease-out; left: 72.5%; top: 65%"></div>

                <div aria-hidden="true" style="position: absolute; right: -190px; top: -210px; width: 680px; height: 680px; pointer-events: none">
                    <div class="spin-slow" style="position: absolute; inset: 0; border-radius: 999px; border: 1.5px dashed rgba(255,255,255,0.14)"></div>
                    <div class="deco-ring" style="position: absolute; inset: 70px; border-radius: 999px; border: 1.5px solid rgba(255,255,255,0.16)"></div>
                    <div class="deco-ring" style="position: absolute; inset: 150px; border-radius: 999px; border: 1.5px solid rgba(255,255,255,0.18); animation-delay: -2s"></div>
                    <div class="deco-ring" style="position: absolute; inset: 230px; border-radius: 999px; border: 1.5px solid rgba(214,154,66,0.35); animation-delay: -4s"></div>
                </div>
                <div aria-hidden="true" style="position: absolute; left: -170px; bottom: -200px; width: 520px; height: 520px; pointer-events: none">
                    <div class="deco-ring" style="position: absolute; inset: 0; border-radius: 999px; border: 1.5px solid rgba(214,154,66,0.22); animation-delay: -1s"></div>
                    <div class="deco-ring" style="position: absolute; inset: 80px; border-radius: 999px; border: 1.5px solid rgba(214,154,66,0.28); animation-delay: -3s"></div>
                </div>

                <div class="chip-wrap" data-d="-22" aria-hidden="true" style="position: absolute; left: 5%; top: 27%; transition: transform .5s ease-out">
                    <div class="chip-in" style="display: flex; align-items: center; gap: 10px; padding: 10px 18px; border-radius: 999px; background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.2); color: #FFFFFF; font-size: 14px; font-weight: 600; backdrop-filter: blur(6px)">
                        <x-icono nombre="libro" class="h-[18px] w-[18px]" style="color: var(--mostaza-suave)" /> Cursos
                    </div>
                </div>
                <div class="chip-wrap" data-d="16" aria-hidden="true" style="position: absolute; left: 9%; top: 64%; transition: transform .5s ease-out">
                    <div class="chip-in" style="animation-delay: -2.5s; display: flex; align-items: center; gap: 10px; padding: 10px 18px; border-radius: 999px; background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.2); color: #FFFFFF; font-size: 14px; font-weight: 600; backdrop-filter: blur(6px)">
                        <x-icono nombre="tarea" class="h-[18px] w-[18px]" style="color: var(--mostaza-suave)" /> Tareas
                    </div>
                </div>
                <div class="chip-wrap" data-d="-14" aria-hidden="true" style="position: absolute; right: 6%; top: 36%; transition: transform .5s ease-out">
                    <div class="chip-in" style="animation-delay: -4s; display: flex; align-items: center; gap: 10px; padding: 10px 18px; border-radius: 999px; background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.2); color: #FFFFFF; font-size: 14px; font-weight: 600; backdrop-filter: blur(6px)">
                        <x-icono nombre="calendario" class="h-[18px] w-[18px]" style="color: var(--mostaza-suave)" /> Calendario
                    </div>
                </div>
                <div class="chip-wrap" data-d="24" aria-hidden="true" style="position: absolute; right: 10%; top: 66%; transition: transform .5s ease-out">
                    <div class="chip-in" style="animation-delay: -1.2s; display: flex; align-items: center; gap: 10px; padding: 10px 18px; border-radius: 999px; background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.2); color: #FFFFFF; font-size: 14px; font-weight: 600; backdrop-filter: blur(6px)">
                        <x-icono nombre="chat" class="h-[18px] w-[18px]" style="color: var(--mostaza-suave)" /> Asistente con IA
                    </div>
                </div>

                <div style="position: relative; z-index: 1; max-width: 900px; display: flex; flex-direction: column; align-items: center; gap: 22px">
                    <span class="fu d1" style="display: inline-flex; align-items: center; gap: 10px; padding: 8px 18px; border-radius: 999px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.16); font-size: 13px; font-weight: 700; letter-spacing: 0.14em; color: var(--mostaza-suave)">
                        <span class="dot-pulse" style="width: 8px; height: 8px; border-radius: 999px; background: var(--mostaza)"></span>
                        PLATAFORMA ACADÉMICA
                    </span>
                    <h1 class="fu d2" style="margin: 0; font-size: clamp(38px, 5.4vw, 68px); font-weight: 800; letter-spacing: -0.035em; line-height: 1.06; color: #FFFFFF; text-wrap: balance">Aprende, enseña y organiza <span class="hl">todo en un solo lugar</span></h1>
                    <p class="fu d3" style="margin: 0; max-width: 720px; font-size: clamp(16px, 1.5vw, 19px); line-height: 1.65; color: rgba(255,255,255,0.86); text-wrap: balance">
                        <span style="display: block">Cursos, tareas, quizzes, calendario y un asistente con IA</span>
                        <span style="display: block">Todo lo que necesita tu institución para dar seguimiento al progreso académico.</span>
                    </p>
                </div>

                <a href="#funciones" class="fu d4 cue" aria-label="Ver qué ofrece LearnUp" style="position: absolute; left: 50%; bottom: 96px; margin-left: -23px; width: 46px; height: 46px; border-radius: 999px; border: 1.5px solid rgba(255,255,255,0.38); display: flex; align-items: center; justify-content: center; color: #FFFFFF; z-index: 1">
                    <svg class="bob" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </a>

                <svg aria-hidden="true" viewBox="0 0 1440 80" preserveAspectRatio="none" style="position: absolute; left: 0; bottom: -1px; width: 100%; height: 80px; display: block"><path d="M0 80V44C240 6 480 0 720 26s480 40 720 6V80z" fill="#F3F1EB"/></svg>
            </section>

            {{-- Características --}}
            <section id="funciones" style="padding: 56px clamp(20px, 4vw, 48px) 96px">
                <div style="max-width: 1360px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; gap: 56px">
                    <div class="reveal" style="max-width: 760px; text-align: center; display: flex; flex-direction: column; gap: 14px">
                        <h2 style="margin: 0; font-size: clamp(30px, 3.4vw, 44px); font-weight: 800; letter-spacing: -0.03em; line-height: 1.12; color: var(--p800); text-wrap: balance">Todo lo que necesitas para aprender mejor</h2>
                        <p style="margin: 0; font-size: 18px; line-height: 1.6; color: #55625E; text-wrap: balance">Una sola plataforma para estudiantes, profesores y administradores.</p>
                    </div>

                    <div style="width: 100%; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px">
                        @foreach ([
                            ['icono' => 'libro', 'bg' => 'color-mix(in srgb, var(--p800) 18%, #fff)', 'titulo' => 'Cursos y contenidos', 'texto' => 'Unidades, materiales y todo el contenido de cada curso organizado en un solo lugar.'],
                            ['icono' => 'tarea', 'bg' => 'var(--mostaza-suave)', 'titulo' => 'Tareas y calificaciones', 'texto' => 'Entrega trabajos, recibe retroalimentación y consulta tus notas al instante.'],
                            ['icono' => 'calendario', 'bg' => 'color-mix(in srgb, var(--ok900) 14%, #fff)', 'titulo' => 'Calendario integrado', 'texto' => 'Fechas límite, recordatorios y eventos propios, combinados en un solo calendario.'],
                            ['icono' => 'chat', 'bg' => 'color-mix(in srgb, var(--mostaza) 22%, #fff)', 'titulo' => 'Asistente con IA', 'texto' => 'Un bot que responde tus dudas y te avisa si te estás atrasando en un curso.'],
                        ] as $caracteristica)
                            <article class="fcard reveal" style="background: #FFFFFF; border: 1px solid var(--sec2); border-radius: 22px; padding: 28px 28px 32px; display: flex; flex-direction: column; gap: 14px">
                                <div class="ftile" style="width: 56px; height: 56px; border-radius: 16px; background: {{ $caracteristica['bg'] }}; color: var(--p800); display: flex; align-items: center; justify-content: center; margin-bottom: 8px">
                                    <x-icono :nombre="$caracteristica['icono']" class="h-[26px] w-[26px]" />
                                </div>
                                <h3 style="margin: 0; font-size: 20px; font-weight: 700; letter-spacing: -0.02em; color: var(--p800)">{{ $caracteristica['titulo'] }}</h3>
                                <p style="margin: 0; font-size: 15px; line-height: 1.65; color: #55625E">{{ $caracteristica['texto'] }}</p>
                                <div class="fbar" aria-hidden="true"></div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Pie de página --}}
            <footer style="margin-top: auto; border-top: 1px solid var(--sec2); padding: 32px clamp(20px, 4vw, 48px); text-align: center; font-size: 14px; color: #6B7773">
                &copy; {{ now()->year }} {{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}. Todos los derechos reservados.
            </footer>
        </div>

        <script>
            (function () {
                var hero = document.getElementById('hero');
                var glow = document.getElementById('glow');
                var chips = [].slice.call(document.querySelectorAll('.chip-wrap'));
                function set(nx, ny) {
                    glow.style.left = (((nx + 1) / 2) * 100).toFixed(1) + '%';
                    glow.style.top = (((ny + 1) / 2) * 100).toFixed(1) + '%';
                    chips.forEach(function (c) {
                        var d = parseFloat(c.getAttribute('data-d'));
                        c.style.transform = 'translate3d(' + (nx * d).toFixed(1) + 'px,' + (ny * d).toFixed(1) + 'px,0)';
                    });
                }
                hero.addEventListener('mousemove', function (e) {
                    var r = hero.getBoundingClientRect();
                    set(((e.clientX - r.left) / r.width - 0.5) * 2, ((e.clientY - r.top) / r.height - 0.5) * 2);
                });
                set(0.45, 0.3);
            })();
        </script>
    </body>
</html>
