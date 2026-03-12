<!-- Mobile Overlay -->
<div 
    x-show="sidebarOpen" 
    @click="sidebarOpen = false"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-black/50 z-40 lg:hidden"
    x-cloak
></div>

<!-- Sidebar -->
<aside 
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform transition-transform duration-200 ease-in-out lg:transform-none flex flex-col h-screen dark:bg-slate-900 dark:border-slate-800"
>
    <!-- Logo -->
    <div class="h-16 flex items-center px-6 border-b border-gray-100 dark:border-slate-800">
        <span class="text-2xl font-bold text-brand">FACILITA</span>
    </div>

    <!-- Nav Items -->
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <x-nav-link href="/dashboard/home" :active="request()->is('dashboard/home') || request()->is('dashboard')" icon="house">
            Home
        </x-nav-link>

        <x-nav-link href="/dashboard/overview" :active="request()->is('dashboard/overview')" icon="layout-dashboard">
            Visao Geral
        </x-nav-link>

        <x-nav-link href="/dashboard/companies" :active="request()->is('dashboard/companies')" icon="store">
            Marketplace
        </x-nav-link>

        <x-nav-link href="/facilita-vida" :active="request()->is('facilita-vida')" icon="heart-pulse">
            Facilita Vida
        </x-nav-link>

        @if (auth()->user()->isHospital())
            <x-nav-link href="/hospital/dashboard" :active="request()->is('hospital*')" icon="stethoscope">
                Dashboard Hospital
            </x-nav-link>
        @endif

        @if (auth()->user()->canAccessCompanyArea())
            <a href="/dashboard/my-company" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ request()->is('dashboard/my-company') ? 'bg-orange-50 text-brand dark:bg-slate-800 dark:text-white' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                <i data-lucide="building-2" class="w-5 h-5"></i>
                <span class="flex-1">Minha Empresa</span>
                <span
                    x-show="pendingOrders > 0"
                    x-text="pendingOrders > 99 ? '99+' : pendingOrders"
                    class="min-w-[20px] h-5 px-1.5 rounded-full bg-brand text-white text-[10px] font-bold flex items-center justify-center"
                    x-cloak
                ></span>
            </a>
        @endif

        <x-nav-link href="/dashboard/needy" :active="request()->is('dashboard/needy')" icon="heart">
            Necessitados
        </x-nav-link>

        <x-nav-link href="/dashboard/blood" :active="request()->is('dashboard/blood')" icon="droplet">
            Doacao de Sangue
        </x-nav-link>

        <x-nav-link href="/dashboard/wallet" :active="request()->is('dashboard/wallet')" icon="wallet">
            Carteira Digital
        </x-nav-link>

        <a href="/dashboard/cart" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ request()->is('dashboard/cart') ? 'bg-orange-50 text-brand dark:bg-slate-800 dark:text-white' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            <span class="flex-1">Carrinho</span>
            <span
                x-show="$store.cart && $store.cart.count > 0"
                x-text="$store.cart.count > 99 ? '99+' : $store.cart.count"
                class="min-w-[20px] h-5 px-1.5 rounded-full bg-brand text-white text-[10px] font-bold flex items-center justify-center"
                x-cloak
            ></span>
        </a>

        <x-nav-link href="/dashboard/entertainment" :active="request()->is('dashboard/entertainment')" icon="clapperboard">
            Entretenimento
        </x-nav-link>

        <a href="/dashboard/chat" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ request()->is('dashboard/chat*') ? 'bg-orange-50 text-brand dark:bg-slate-800 dark:text-white' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
            <i data-lucide="message-square" class="w-5 h-5"></i>
            <span class="flex-1">Mensagens</span>
            <span
                x-show="$store.chat && Number($store.chat.unread) > 0"
                x-text="Number($store.chat.unread) > 99 ? '99+' : $store.chat.unread"
                class="min-w-[20px] h-5 px-1.5 rounded-full bg-brand text-white text-[10px] font-bold flex items-center justify-center"
            ></span>
        </a>

        <x-nav-link href="/dashboard/profile" :active="request()->is('dashboard/profile')" icon="settings">
            Meu Perfil
        </x-nav-link>

        @if (auth()->user()->is_admin ?? false)
            <x-nav-link href="/admin" :active="request()->is('admin*')" icon="shield-check">
                Administracao
            </x-nav-link>
        @endif
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-gray-100 dark:border-slate-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-600 rounded-xl hover:bg-red-50 w-full transition-colors dark:hover:bg-red-500/10">
                <i data-lucide="log-out" class="w-5 h-5"></i>
                Sair
            </button>
        </form>
    </div>
</aside>
