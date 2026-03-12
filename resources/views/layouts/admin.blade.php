<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facilita Admin - @yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    @include('components.frontend-assets')
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#FF6B00',
                            50: '#fff7ed',
                            100: '#ffedd5',
                            600: '#ea580c',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen">
        <div id="admin-overlay" class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"></div>
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-white border-r border-gray-100 p-6 flex flex-col transform -translate-x-full transition-transform duration-300 md:translate-x-0 dark:bg-slate-900 dark:border-slate-800">
            <a href="{{ route('admin.dashboard') }}" class="text-2xl font-black text-brand">FACILITA</a>
            <p class="text-xs text-gray-400 mt-1 dark:text-slate-400">Painel Administrativo</p>

            <div class="mt-8 flex-1 flex flex-col overflow-hidden">
            <nav class="space-y-2 overflow-y-auto pr-2 custom-scroll flex-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.users') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="users" class="w-4 h-4"></i> Usuarios
                </a>
                <a href="{{ route('admin.companies') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.companies') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="building-2" class="w-4 h-4"></i> Empresas
                </a>
                <a href="{{ route('admin.hospitals') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.hospitals*') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="cross" class="w-4 h-4"></i> Hospitais
                </a>
                <a href="{{ route('admin.facilita-vida.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.facilita-vida.*') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="heart-pulse" class="w-4 h-4"></i> Facilita Vida
                </a>
                <a href="{{ route('admin.needy') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.needy') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="heart-handshake" class="w-4 h-4"></i> Necessitados
                </a>
                <a href="{{ route('admin.audit.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.audit.*') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i> Auditoria Geral
                </a>
                <a href="{{ route('admin.wallets') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.wallets') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="wallet" class="w-4 h-4"></i> Carteiras
                </a>
                <a href="{{ route('admin.security') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.security*') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="shield" class="w-4 h-4"></i> Seguranca
                </a>
                <a href="{{ route('admin.settings.system.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.settings.system.*') ? 'bg-orange-50 text-brand font-bold border border-orange-100 dark:bg-slate-800 dark:text-white dark:border-slate-700' : 'text-gray-600 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i data-lucide="settings-2" class="w-4 h-4"></i> Sistema
                </a>
            </nav>

            <div class="pt-6 border-t border-gray-100 dark:border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm text-gray-500 hover:text-brand dark:text-slate-400 dark:hover:text-white">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar ao sistema
                </a>
            </div>
            </div>
        </aside>

        <div class="md:ml-72">
            <header class="fixed top-0 left-0 right-0 md:left-72 h-16 bg-white border-b border-gray-100 px-4 md:px-8 flex items-center justify-between z-30 dark:bg-slate-900 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <button id="admin-menu-btn" type="button" class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </button>
                    <h1 class="text-lg font-bold text-gray-900 dark:text-slate-100">@yield('page_title', 'Admin')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleTheme()" class="text-gray-500 hover:text-brand transition-colors dark:text-slate-300 dark:hover:text-white">
                        <i data-lucide="moon" class="w-4 h-4 dark:hidden"></i>
                        <i data-lucide="sun" class="w-4 h-4 hidden dark:block"></i>
                    </button>
                    <span class="text-sm text-gray-600 dark:text-slate-300">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10">Sair</button>
                    </form>
                </div>
            </header>

            <main class="p-4 md:p-8 pt-20 md:pt-24">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-overlay');
            const toggle = document.getElementById('admin-menu-btn');
            if (!sidebar || !overlay || !toggle) return;

            const open = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            };
            const close = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            };
            toggle.addEventListener('click', open);
            overlay.addEventListener('click', close);
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    overlay.classList.add('hidden');
                    sidebar.classList.remove('-translate-x-full');
                } else {
                    sidebar.classList.add('-translate-x-full');
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
