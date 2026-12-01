<nav style="display: flex; align-items: center; gap: 10px">
    @auth
        <a href="{{ url('/dashboard') }}" wire:navigate class="btn-login"
            style="display: inline-flex; align-items: center; gap: 10px; min-height: 48px; padding: 0 26px; border-radius: 999px; background: var(--mostaza); color: var(--p900); font-size: 15px; font-weight: 700">
            Ir a mi panel
            <svg class="arr" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    @else
        <a href="{{ route('login') }}" wire:navigate class="btn-login"
            style="display: inline-flex; align-items: center; gap: 10px; min-height: 48px; padding: 0 26px; border-radius: 999px; background: var(--mostaza); color: var(--p900); font-size: 15px; font-weight: 700">
            Iniciar sesión
            <svg class="arr" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    @endauth
</nav>
