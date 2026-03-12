@php
    $core = (bool) ($core ?? true);
    $allowDarkMode = isset($allowDarkMode) ? (bool) $allowDarkMode : true;
    $mode = frontend_asset_mode();
    $libs = config('frontend_assets.libraries', []);
    $tailwind = $libs['tailwind'] ?? [];
    $alpine = $libs['alpine'] ?? [];
    $lucide = $libs['lucide'] ?? [];
    $leaflet = $libs['leaflet'] ?? [];
    $chartjs = $libs['chartjs'] ?? [];
    $withLeaflet = (bool) ($includeLeaflet ?? false);
    $withChartJs = (bool) ($includeChartJs ?? false);
    $withBootstrap = (bool) ($includeBootstrap ?? false);
    $withFontawesome = (bool) ($includeFontawesome ?? false);
    $bootstrap = $libs['bootstrap'] ?? [];
    $fontawesome = $libs['fontawesome'] ?? [];
@endphp

@if ($core && frontend_asset_preload_enabled())
    <link rel="preload" href="{{ asset('css/theme.css') }}" as="style">
    @if ($allowDarkMode)
        <link rel="preload" href="{{ asset('js/theme.js') }}" as="script">
    @endif
    <link rel="preload" href="{{ asset_versioned('css/app.css') }}" as="style">
    <link rel="preload" href="{{ asset_versioned('js/app.js') }}" as="script">
@endif

@if ($core)
    @if ($allowDarkMode)
        <script>
            (function () {
                try {
                    var savedTheme = localStorage.getItem('theme');
                    var theme = savedTheme === 'dark' ? 'dark' : 'light';
                    document.documentElement.setAttribute('data-theme', theme);
                    document.documentElement.classList.toggle('dark', theme === 'dark');
                } catch (e) {
                    document.documentElement.setAttribute('data-theme', 'light');
                    document.documentElement.classList.remove('dark');
                }
            })();
        </script>
    @else
        <script>
            (function () {
                document.documentElement.setAttribute('data-theme', 'light');
                document.documentElement.classList.remove('dark');
                window.applyTheme = function () { return 'light'; };
                window.toggleTheme = function () { return 'light'; };
            })();
        </script>
    @endif
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @if ($allowDarkMode)
        <script src="{{ asset('js/theme.js') }}"></script>
    @endif
    <link rel="stylesheet" href="{{ asset_versioned('css/app.css') }}">
    <script defer src="{{ asset_versioned('js/app.js') }}"></script>
@endif

<script>
    window.__facilitaLoadScript = function (src, defer) {
        var script = document.createElement('script');
        script.src = src;
        if (defer) script.defer = true;
        document.head.appendChild(script);
    };

    window.__facilitaLoadStyle = function (href) {
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = href;
        document.head.appendChild(link);
    };
</script>

@if ($core)
    @if ($mode === 'local')
        <script src="{{ asset($tailwind['local'] ?? 'assets/js/tailwindcss.js') }}"></script>
        <script defer src="{{ asset($alpine['local'] ?? 'assets/js/alpine.min.js') }}"></script>
        <script src="{{ asset($lucide['local'] ?? 'assets/js/lucide.min.js') }}"></script>
    @else
        <script src="{{ $tailwind['cdn'] ?? '' }}" crossorigin="anonymous" onerror="window.__facilitaLoadScript('{{ asset($tailwind['local'] ?? 'assets/js/tailwindcss.js') }}', false)"></script>
        <script defer src="{{ $alpine['cdn'] ?? '' }}" crossorigin="anonymous" onerror="window.__facilitaLoadScript('{{ asset($alpine['local'] ?? 'assets/js/alpine.min.js') }}', true)"></script>
        <script src="{{ $lucide['cdn'] ?? '' }}" crossorigin="anonymous" onerror="window.__facilitaLoadScript('{{ asset($lucide['local'] ?? 'assets/js/lucide.min.js') }}', false)"></script>
        <script>
            setTimeout(function () {
                if (!window.Alpine) {
                    window.__facilitaLoadScript('{{ asset($alpine['local'] ?? 'assets/js/alpine.min.js') }}', true);
                }
                if (!window.lucide) {
                    window.__facilitaLoadScript('{{ asset($lucide['local'] ?? 'assets/js/lucide.min.js') }}', false);
                }
            }, 1000);
        </script>
    @endif
@endif

@if ($withLeaflet)
    @if ($mode === 'local')
        <link rel="stylesheet" href="{{ asset($leaflet['css_local'] ?? 'assets/css/leaflet.min.css') }}">
        <script src="{{ asset($leaflet['js_local'] ?? 'assets/js/leaflet.min.js') }}"></script>
    @else
        <link
            rel="stylesheet"
            href="{{ $leaflet['css_cdn'] ?? '' }}"
            integrity="{{ $leaflet['css_sri'] ?? '' }}"
            crossorigin="anonymous"
            onerror="window.__facilitaLoadStyle('{{ asset($leaflet['css_local'] ?? 'assets/css/leaflet.min.css') }}')"
        >
        <script
            src="{{ $leaflet['js_cdn'] ?? '' }}"
            integrity="{{ $leaflet['js_sri'] ?? '' }}"
            crossorigin="anonymous"
            onerror="window.__facilitaLoadScript('{{ asset($leaflet['js_local'] ?? 'assets/js/leaflet.min.js') }}', false)"
        ></script>
        <script>
            setTimeout(function () {
                if (typeof window.L === 'undefined') {
                    window.__facilitaLoadStyle('{{ asset($leaflet['css_local'] ?? 'assets/css/leaflet.min.css') }}');
                    window.__facilitaLoadScript('{{ asset($leaflet['js_local'] ?? 'assets/js/leaflet.min.js') }}', false);
                }
            }, 1200);
        </script>
    @endif
@endif

@if ($withChartJs)
    @if ($mode === 'local')
        <script src="{{ asset($chartjs['local'] ?? 'assets/js/chart.umd.min.js') }}"></script>
    @else
        <script src="{{ $chartjs['cdn'] ?? '' }}" crossorigin="anonymous" onerror="window.__facilitaLoadScript('{{ asset($chartjs['local'] ?? 'assets/js/chart.umd.min.js') }}', false)"></script>
        <script>
            setTimeout(function () {
                if (typeof window.Chart === 'undefined') {
                    window.__facilitaLoadScript('{{ asset($chartjs['local'] ?? 'assets/js/chart.umd.min.js') }}', false);
                }
            }, 1200);
        </script>
    @endif
@endif

@if ($withBootstrap)
    @if ($mode === 'local')
        <link rel="stylesheet" href="{{ asset($bootstrap['css_local'] ?? 'assets/css/bootstrap.min.css') }}">
        <script src="{{ asset($bootstrap['js_local'] ?? 'assets/js/bootstrap.bundle.min.js') }}"></script>
    @else
        <link
            rel="stylesheet"
            href="{{ $bootstrap['css_cdn'] ?? '' }}"
            integrity="{{ $bootstrap['css_sri'] ?? '' }}"
            crossorigin="anonymous"
            onerror="window.__facilitaLoadStyle('{{ asset($bootstrap['css_local'] ?? 'assets/css/bootstrap.min.css') }}')"
        >
        <script
            src="{{ $bootstrap['js_cdn'] ?? '' }}"
            integrity="{{ $bootstrap['js_sri'] ?? '' }}"
            crossorigin="anonymous"
            onerror="window.__facilitaLoadScript('{{ asset($bootstrap['js_local'] ?? 'assets/js/bootstrap.bundle.min.js') }}', false)"
        ></script>
        <script>
            setTimeout(function () {
                if (typeof window.bootstrap === 'undefined') {
                    window.__facilitaLoadStyle('{{ asset($bootstrap['css_local'] ?? 'assets/css/bootstrap.min.css') }}');
                    window.__facilitaLoadScript('{{ asset($bootstrap['js_local'] ?? 'assets/js/bootstrap.bundle.min.js') }}', false);
                }
            }, 1200);
        </script>
    @endif
@endif

@if ($withFontawesome)
    @if ($mode === 'local')
        <link rel="stylesheet" href="{{ asset($fontawesome['css_local'] ?? 'assets/css/fontawesome.min.css') }}">
    @else
        <link
            rel="stylesheet"
            href="{{ $fontawesome['css_cdn'] ?? '' }}"
            crossorigin="anonymous"
            onerror="window.__facilitaLoadStyle('{{ asset($fontawesome['css_local'] ?? 'assets/css/fontawesome.min.css') }}')"
        >
    @endif
@endif

@if ($core && frontend_service_worker_enabled())
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function () {});
            });
        }
    </script>
@endif
