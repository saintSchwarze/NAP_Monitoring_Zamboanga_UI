<div class="nap-staff-login nap-staff-login--entering">
    <header class="nap-staff-login__header">
        <div class="nap-staff-login__header-inner">
        <a class="nap-staff-login__brand" href="{{ route('landing') }}" aria-label="NAP Monitoring System homepage">
            <img class="nap-staff-login__logo nap-staff-login__logo--light" src="{{ asset('images/parasat-logo-black.png') }}" alt="Parasat HD">
            <img class="nap-staff-login__logo nap-staff-login__logo--dark" src="{{ asset('images/parasat-logo-white.png') }}" alt="">
            <span class="nap-staff-login__divider" aria-hidden="true"></span>
            <span class="nap-staff-login__brand-name">NAP Monitoring System</span>
        </a>
        <nav class="nap-staff-login__nav" aria-label="Main navigation">
            <a href="/#overview">Overview</a>
            <a href="/#workspace">Workspace</a>
        </nav>
        <div class="nap-staff-login__theme" role="group" aria-label="Color theme">
            <button type="button" data-theme-mode="light" aria-pressed="false">Light</button>
            <button type="button" data-theme-mode="dark" aria-pressed="false">Dark</button>
            <button type="button" data-theme-mode="system" aria-pressed="false">System</button>
        </div>
        <a class="nap-staff-login__home-link" href="{{ route('landing') }}">Back to Homepage</a>
        </div>
    </header>

    <main class="nap-staff-login__main">
        <section class="nap-staff-login__intro">
            <div class="nap-staff-login__eyebrow"><span></span> Network Operations - Zamboanga</div>
            <h1>Keep every network<br><span>connection in view.</span></h1>
            <p>Sign in to manage network equipment, access points, subscriber services, and operational records.</p>
            <div class="nap-staff-login__capabilities" aria-label="Staff workspace capabilities">
                <span><i>01</i> Network Inventory</span>
                <span><i>02</i> Coverage Map</span>
                <span><i>03</i> Subscriber Operations</span>
            </div>
        </section>

        <section class="nap-staff-login__panel" aria-label="Staff Sign In">
            <div class="nap-staff-login__panel-heading">
                <div class="nap-staff-login__panel-kicker">Secure Workspace - Staff</div>
                <h2>{{ $this->getHeading() }}</h2>
                <p>Enter your staff account details to continue.</p>
            </div>

            <div class="nap-staff-login__form">
                {{ $this->content }}
            </div>
        </section>
    </main>

    <footer class="nap-staff-login__footer">
        <span>Parasat Cable TV, Inc.</span>
        <span>NAP Monitoring System <i>·</i> Zamboanga City, Philippines</span>
    </footer>
</div>

@script
<script>
    (() => {
        const page = document.querySelector('.nap-staff-login');
        if (page) window.requestAnimationFrame(() => window.requestAnimationFrame(() => page.classList.remove('nap-staff-login--entering')));

        const themeButtons = [...document.querySelectorAll('.nap-staff-login__theme [data-theme-mode]')];
        const themeKey = 'filament:theme:mode';
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
        const applyTheme = (mode, persist = false) => {
            const resolvedMode = mode === 'system' ? (systemTheme.matches ? 'dark' : 'light') : mode;
            document.documentElement.classList.toggle('dark', resolvedMode === 'dark');
            document.documentElement.style.colorScheme = resolvedMode;
            themeButtons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.themeMode === mode)));

            if (persist) {
                localStorage.setItem(themeKey, mode);
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: mode }));
            }
        };

        applyTheme(localStorage.getItem(themeKey) || 'system');
        themeButtons.forEach((button) => button.addEventListener('click', () => applyTheme(button.dataset.themeMode, true)));
        systemTheme.addEventListener('change', () => {
            if ((localStorage.getItem(themeKey) || 'system') === 'system') applyTheme('system');
        });
    })();
</script>
@endscript
