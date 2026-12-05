<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|fraunces:600,600i&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @keyframes fadeUp { from { opacity: 0; transform: translateY(24px) } to { opacity: 1; transform: none } }
            @keyframes ringPulse { 0%, 100% { transform: scale(1); opacity: 1 } 50% { transform: scale(1.045); opacity: .55 } }
            @keyframes spin { to { transform: rotate(360deg) } }
            @keyframes sweep { from { background-size: 0% .13em } to { background-size: 100% .13em } }
            @keyframes dot { 0%, 100% { opacity: 1; transform: scale(1) } 50% { opacity: .4; transform: scale(.7) } }
            .fu { animation: fadeUp .8s cubic-bezier(.2, .7, .2, 1) both }
            .d1 { animation-delay: .1s } .d2 { animation-delay: .25s } .d3 { animation-delay: .4s }
            .deco-ring { animation: ringPulse 7s ease-in-out infinite }
            .spin-slow { animation: spin 90s linear infinite }
            .dot-pulse { animation: dot 2s ease-in-out infinite }
            .hl { background: linear-gradient(var(--mostaza), var(--mostaza)) no-repeat 0 96%/0% .13em; animation: sweep 1.1s .8s ease-out forwards; color: var(--mostaza-suave); font-family: 'Fraunces', Georgia, 'Times New Roman', serif; font-style: italic; font-weight: 600; font-size: 1.05em; letter-spacing: -0.02em }
            .inp:focus { outline: none; border-color: var(--p800) !important; box-shadow: 0 0 0 4px color-mix(in srgb, var(--mostaza) 35%, transparent) }
            .go { transition: transform .2s ease, background .2s ease, box-shadow .2s ease }
            .go:hover { transform: translateY(-2px); box-shadow: 0 10px 22px color-mix(in srgb, var(--mostaza) 42%, transparent) }
            .go:active { transform: translateY(0) }
            .arr { transition: transform .2s ease }
            .go:hover .arr { transform: translateX(4px) }
            .eye:hover { background: var(--mint) }
            .lnk { transition: color .15s }
            .lnk:hover { color: var(--p800); text-decoration: underline }
            .m-logo { display: none }
            @media (max-width: 900px) { .lg-left { display: none !important } .m-logo { display: flex !important } }
            @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important } }
        </style>
    </head>
    <body class="tema-profesor antialiased" style="margin: 0; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--ink); background: var(--mint)">
        <div style="height: 100vh; overflow: hidden; display: flex; align-items: stretch">

            {{-- Panel izquierdo --}}
            <section class="lg-left" style="position: relative; overflow: hidden; flex: 1 1 560px; background: var(--p900); box-sizing: border-box; padding: 32px clamp(32px, 5vw, 72px); display: flex; flex-direction: column; justify-content: space-between">
                <div aria-hidden="true" style="position: absolute; inset: 0; background: radial-gradient(800px 520px at 10% 0%, rgba(243,241,235,0.12), transparent 62%), radial-gradient(700px 520px at 100% 100%, rgba(214,154,66,0.18), transparent 62%); pointer-events: none"></div>
                <div aria-hidden="true" style="position: absolute; right: -200px; top: -200px; width: 640px; height: 640px; pointer-events: none">
                    <div class="spin-slow" style="position: absolute; inset: 0; border-radius: 999px; border: 1.5px dashed rgba(255,255,255,0.14)"></div>
                    <div class="deco-ring" style="position: absolute; inset: 70px; border-radius: 999px; border: 1.5px solid rgba(255,255,255,0.16)"></div>
                    <div class="deco-ring" style="position: absolute; inset: 150px; border-radius: 999px; border: 1.5px solid rgba(255,255,255,0.18); animation-delay: -2s"></div>
                    <div class="deco-ring" style="position: absolute; inset: 225px; border-radius: 999px; border: 1.5px solid rgba(214,154,66,0.35); animation-delay: -4s"></div>
                </div>
                <div aria-hidden="true" style="position: absolute; left: -160px; bottom: -190px; width: 500px; height: 500px; pointer-events: none">
                    <div class="deco-ring" style="position: absolute; inset: 0; border-radius: 999px; border: 1.5px solid rgba(214,154,66,0.22); animation-delay: -1s"></div>
                    <div class="deco-ring" style="position: absolute; inset: 80px; border-radius: 999px; border: 1.5px solid rgba(214,154,66,0.28); animation-delay: -3s"></div>
                </div>

                <a href="/" wire:navigate style="position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 12px; align-self: flex-start">
                    <x-application-logo class="h-9 w-auto fill-current" style="color: var(--mostaza)" />
                    <span style="font-size: 24px; font-weight: 800; letter-spacing: -0.03em; color: #FFFFFF">{{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</span>
                </a>

                <div style="position: relative; z-index: 1; max-width: 560px; display: flex; flex-direction: column; gap: 20px">
                    <span class="fu d1" style="display: inline-flex; align-items: center; gap: 10px; align-self: flex-start; padding: 8px 16px; border-radius: 999px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.16); font-size: 12px; font-weight: 700; letter-spacing: 0.14em; color: var(--mostaza-suave)">
                        <span class="dot-pulse" style="width: 8px; height: 8px; border-radius: 999px; background: var(--mostaza)"></span>
                        PLATAFORMA ACADÉMICA
                    </span>
                    <h2 class="fu d2" style="margin: 0; font-size: clamp(34px, 3.8vw, 54px); font-weight: 800; letter-spacing: -0.035em; line-height: 1.08; color: #FFFFFF; text-wrap: balance">Aprende, enseña y organiza <span class="hl">todo en un solo lugar</span></h2>
                    <p class="fu d3" style="margin: 0; font-size: 17px; line-height: 1.65; color: rgba(255,255,255,0.84)">Cursos, tareas, quizzes, calendario y un asistente con IA.</p>
                </div>

                <span style="position: relative; z-index: 1; font-size: 13px; color: rgba(255,255,255,0.6)">&copy; {{ now()->year }} {{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</span>
            </section>

            {{-- Panel del formulario --}}
            <section style="flex: 1 1 480px; min-width: 0; min-height: 0; overflow-y: auto; box-sizing: border-box; padding: 20px clamp(20px, 5vw, 72px); display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 18px">
                <div style="width: 100%; max-width: 440px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-shrink: 0">
                    <a href="/" wire:navigate class="lnk m-logo" style="align-items: center; gap: 10px">
                        <span style="width: 34px; height: 34px; border-radius: 10px; background: var(--p800); display: flex; align-items: center; justify-content: center">
                            <x-application-logo class="h-[19px] w-[19px] fill-current" style="color: var(--mostaza-suave)" />
                        </span>
                        <span style="font-size: 20px; font-weight: 800; letter-spacing: -0.03em; color: var(--p800)">{{ app(\App\Services\ConfiguracionPlataforma::class)->nombreInstitucion() }}</span>
                    </a>
                    <a href="/" wire:navigate class="lnk" style="display: inline-flex; align-items: center; gap: 8px; min-height: 44px; font-size: 14px; font-weight: 600; color: #55625E">
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                        Volver al inicio
                    </a>
                </div>

                <div class="fu d1" style="width: 100%; max-width: 440px; box-sizing: border-box; background: #FFFFFF; border: 1px solid var(--sec2); border-radius: 24px; padding: 32px 36px; box-shadow: 0 24px 48px rgba(16,58,51,0.08); flex-shrink: 0">
                    {{ $slot }}
                </div>
            </section>
        </div>
    </body>
</html>
