<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospital - @yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    @include('components.frontend-assets')
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen">
        <div id="hospital-overlay" class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"></div>
        <aside id="hospital-sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-brand text-white p-5 transform -translate-x-full transition-transform duration-300 md:translate-x-0 flex flex-col h-screen dark:bg-[#2a1d14]">
            <div class="pb-4 border-b border-orange-400/40 dark:border-orange-300/25">
                <p class="text-xs uppercase tracking-[0.2em] text-orange-100/90">Facilita Vida</p>
                <p class="text-xl font-black mt-1">Painel Hospital</p>
            </div>

            <nav class="mt-3 space-y-2 overflow-y-auto pr-1 flex-1">
                <a href="{{ route('hospital.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.dashboard') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="layout-dashboard" class="w-4 h-4"></i>Visao Geral</a>
                <a href="{{ route('hospital.specialists.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.specialists.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="stethoscope" class="w-4 h-4"></i>Especialistas</a>
                <a href="{{ route('hospital.blood-stocks.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.blood-stocks.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="droplet" class="w-4 h-4"></i>Estoque de Sangue</a>
                <a href="{{ route('hospital.emergencies.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.emergencies.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="siren" class="w-4 h-4"></i>Emergencias</a>
                <a href="{{ route('hospital.network') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.network') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="network" class="w-4 h-4"></i>Rede de Hospitais</a>
                <a href="{{ route('hospital.appointments.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.appointments.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="calendar-check" class="w-4 h-4"></i>Agendamentos</a>
                <a href="{{ route('hospital.teleconsultations.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.teleconsultations.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="video" class="w-4 h-4"></i>Teleconsultas</a>
                <a href="{{ route('hospital.pharmacies.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.pharmacies.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="building" class="w-4 h-4"></i>Farmacias Internas</a>
                <a href="{{ route('hospital.medications.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.medications.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="pill" class="w-4 h-4"></i>Medicamentos</a>
                <a href="{{ route('hospital.prescriptions.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.prescriptions.*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="file-text" class="w-4 h-4"></i>Receitas Digitais</a>
                <a href="{{ route('hospital.prescriptions.pending') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.prescriptions.pending') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="clipboard-check" class="w-4 h-4"></i>Receitas Pendentes</a>
                <a href="{{ route('hospital.prescriptions.validations') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.prescriptions.validations') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="history" class="w-4 h-4"></i>Historico Validacoes</a>
                <a href="{{ route('hospital.settings') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.settings*') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="settings" class="w-4 h-4"></i>Configuracoes</a>
                <a href="{{ route('hospital.logs') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.logs') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="clipboard-list" class="w-4 h-4"></i>Logs de Atividade</a>
                <a href="{{ route('hospital.blood-groups') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 {{ request()->routeIs('hospital.blood-groups') ? 'bg-orange-700/80 dark:bg-orange-600/30' : '' }}"><i data-lucide="heart-pulse" class="w-4 h-4"></i>Grupos Sanguineos</a>
            </nav>

            <div class="pt-4 border-t border-orange-400/40 dark:border-orange-300/25 mt-4 space-y-2">
                <a href="{{ route('hospital.public', auth()->user()->hospital->id) }}" target="_blank" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30"><i data-lucide="globe" class="w-4 h-4"></i>Perfil Publico</a>
                <button id="hospital-theme-toggle" type="button" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30 text-left">
                    <i data-lucide="moon" class="w-4 h-4"></i>
                    Alternar modo escuro
                </button>
                <a href="{{ route('facilita-vida.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-orange-700/80 dark:hover:bg-orange-600/30"><i data-lucide="arrow-left" class="w-4 h-4"></i>Voltar</a>
            </div>
        </aside>

        <div class="md:pl-72">
            <header class="sticky top-0 z-20 bg-white border-b border-gray-200 px-4 py-3 md:hidden dark:bg-slate-900 dark:border-slate-700">
                <div class="flex items-center justify-between">
                    <button id="hospital-menu-btn" type="button" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-300 text-slate-700 dark:border-slate-600 dark:text-slate-100">
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </button>
                    <button id="hospital-theme-toggle-mobile" type="button" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-300 text-slate-700 dark:border-slate-600 dark:text-slate-100">
                        <i data-lucide="moon" class="w-4 h-4"></i>
                    </button>
                </div>
            </header>

        <main class="p-4 md:p-6">
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
        </div>
    </div>

    <script>
        lucide.createIcons();
        (function () {
            const sidebar = document.getElementById('hospital-sidebar');
            const overlay = document.getElementById('hospital-overlay');
            const btn = document.getElementById('hospital-menu-btn');
            const themeBtn = document.getElementById('hospital-theme-toggle');
            const themeBtnMobile = document.getElementById('hospital-theme-toggle-mobile');
            if (!sidebar || !overlay || !btn) return;

            const open = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            };
            const close = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            };

            btn.addEventListener('click', open);
            overlay.addEventListener('click', close);
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    overlay.classList.add('hidden');
                    sidebar.classList.remove('-translate-x-full');
                } else {
                    sidebar.classList.add('-translate-x-full');
                }
            });

            if (themeBtn) {
                themeBtn.addEventListener('click', () => window.toggleTheme && window.toggleTheme());
            }
            if (themeBtnMobile) {
                themeBtnMobile.addEventListener('click', () => window.toggleTheme && window.toggleTheme());
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
