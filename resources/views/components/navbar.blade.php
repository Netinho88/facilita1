<header class="fixed top-0 left-0 right-0 lg:left-64 bg-white border-b border-gray-200 h-16 flex items-center justify-between px-4 lg:px-8 z-30 dark:bg-slate-900 dark:border-slate-800"
    x-data="navbarSearch()"
    x-init="init()"
>
    <!-- Mobile Menu Button -->
    <button 
        @click="sidebarOpen = !sidebarOpen"
        class="lg:hidden text-gray-500 hover:text-gray-700 focus:outline-none dark:text-slate-300 dark:hover:text-white"
    >
        <i data-lucide="menu" class="w-6 h-6"></i>
    </button>

    <!-- Left Actions -->
    <div class="flex-1 px-4 lg:px-8">
        <form class="max-w-xl" @submit.prevent>
            <div class="relative"> 
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 dark:text-slate-500"></i>
                <input
                    type="text"
                    name="q"
                    x-model="query"
                    placeholder="Pesquisar em todo o sistema..."
                    class="w-full pl-10 pr-10 py-2 rounded-lg border border-gray-200 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                />
                <button type="button" x-show="query.length" @click="clear()" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:text-slate-400 dark:hover:text-slate-200">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <div
                    x-show="open"
                    @click.away="open = false"
                    x-cloak
                    class="absolute left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden dark:bg-slate-900 dark:border-slate-800"
                >
                    <div class="p-3 border-b border-gray-100 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:border-slate-800 dark:text-slate-500">
                        Resultados
                    </div>
                    <div class="max-h-80 overflow-y-auto">
                        <template x-if="loading">
                            <div class="p-4 text-sm text-gray-500 dark:text-slate-400">Buscando...</div>
                        </template>
                        <template x-if="!loading">
                            <div>
                                <template x-if="results.products.length === 0 && results.companies.length === 0 && results.users.length === 0 && results.needy.length === 0 && results.hospitals.length === 0 && results.blood.length === 0 && results.categories.length === 0 && results.entertainment.length === 0">
                                    <div class="p-4 text-sm text-gray-500 dark:text-slate-400">Nenhum resultado encontrado.</div>
                                </template>
                                <template x-if="results.products.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Produtos
                                     </div>
                                </template>
                                <template x-for="item in results.products" :key="`p-${item.id}`">
                                    <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <div class="font-semibold" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.company || 'Empresa'"></div>
                                    </a>
                                </template>

                                <template x-if="results.companies.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Empresas
                                    </div>
                                </template>
                                <template x-for="item in results.companies" :key="`c-${item.id}`">
                                    <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <div class="font-semibold" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.category || 'Categoria'"></div>
                                    </a>
                                </template>

                                <template x-if="results.users.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Usuarios
                                    </div>
                                </template>
                                <template x-for="item in results.users" :key="`u-${item.id}`">
                                    <template x-if="item.url">
                                        <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                            <div class="font-semibold" x-text="item.name"></div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.email"></div>
                                        </a>
                                    </template>
                                    <template x-if="!item.url">
                                        <div class="px-4 py-2 text-sm text-gray-700 dark:text-slate-200">
                                            <div class="font-semibold" x-text="item.name"></div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.email"></div>
                                        </div>
                                    </template>
                                </template>

                                <template x-if="results.needy.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Necessitados
                                    </div>
                                </template>
                                <template x-for="item in results.needy" :key="`n-${item.id}`">
                                    <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <div class="font-semibold" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.email"></div>
                                    </a>
                                </template>

                                <template x-if="results.hospitals.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Hospitais
                                    </div>
                                </template>
                                <template x-for="item in results.hospitals" :key="`h-${item.id}`">
                                    <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <div class="font-semibold" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400" x-text="`${item.type} - ${item.location}`"></div>
                                    </a>
                                </template>

                                <template x-if="results.blood.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Grupos Sanguineos
                                    </div>
                                </template>
                                <template x-for="item in results.blood" :key="`b-${item.id}`">
                                    <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <div class="font-semibold" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.blood_group || 'Grupo sanguineo'"></div>
                                    </a>
                                </template>

                                <template x-if="results.categories.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Categorias
                                    </div>
                                </template>
                                <template x-for="item in results.categories" :key="`cat-${item.id}`">
                                    <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <div class="font-semibold" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.type || 'Categoria'"></div>
                                    </a>
                                </template>

                                <template x-if="results.entertainment.length">
                                    <div class="px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-slate-500">
                                        Entretenimento
                                    </div>
                                </template>
                                <template x-for="item in results.entertainment" :key="`e-${item.id}`">
                                    <a :href="item.url" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <div class="font-semibold" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400" x-text="item.category || 'Conteudo'"></div>
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Right Actions -->
    <div class="flex items-center gap-4">
        @php
            $navWallet = \App\Models\Wallet::firstOrCreate(['user_id' => auth()->id()]);
            $navBalance = $navWallet->balance_available ?? 0;
        @endphp
        <a href="{{ route('wallet.index') }}" class="flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-brand dark:text-slate-300 dark:hover:text-white">
            <i data-lucide="wallet" class="w-5 h-5"></i>
            <span class="hidden md:inline">AOA {{ number_format($navBalance, 2, ',', '.') }}</span>
        </a>
        <a href="/dashboard/cart" class="relative text-gray-500 hover:text-brand transition-colors dark:text-slate-300 dark:hover:text-white">
            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            <span
                x-show="$store.cart && Number($store.cart.count) > 0"
                x-text="Number($store.cart.count) > 99 ? '99+' : $store.cart.count"
                class="absolute -top-2 -right-2 min-w-[18px] h-4 px-1 rounded-full bg-brand text-white text-[10px] font-bold flex items-center justify-center"
            ></span>
        </a>
        <a href="/dashboard/chat" class="relative text-gray-500 hover:text-brand transition-colors dark:text-slate-300 dark:hover:text-white">
            <i data-lucide="message-square" class="w-5 h-5"></i>
            <span
                x-show="$store.chat && Number($store.chat.unread) > 0"
                x-text="Number($store.chat.unread) > 99 ? '99+' : $store.chat.unread"
                class="absolute -top-2 -right-2 min-w-[18px] h-4 px-1 rounded-full bg-brand text-white text-[10px] font-bold flex items-center justify-center"
            ></span>
        </a>
        <button type="button" onclick="toggleTheme()" class="relative text-gray-500 hover:text-brand transition-colors dark:text-slate-300 dark:hover:text-white">
            <i data-lucide="moon" class="w-5 h-5 dark:hidden"></i>
            <i data-lucide="sun" class="w-5 h-5 hidden dark:block"></i>
            <span class="sr-only">Alternar modo</span>
        </button>
        <button class="relative text-gray-500 hover:text-brand transition-colors dark:text-slate-300 dark:hover:text-white">
            <i data-lucide="bell" class="w-5 h-5"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border-2 border-white dark:border-slate-900"></span>
        </button>
        
        <!-- User Dropdown (Simplified) -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 overflow-hidden border border-gray-200 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                    <i data-lucide="user" class="w-5 h-5"></i>
                </div>
                <span class="hidden md:block text-sm font-medium text-gray-700 dark:text-slate-200">{{ auth()->user()->name ?? session('fake_user_name', 'Visitante') }}</span>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 hidden md:block dark:text-slate-500"></i>
            </button>
            
            <!-- Dropdown Menu -->
            <div 
                x-show="open" 
                @click.away="open = false"
                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 dark:bg-slate-900 dark:border-slate-800"
                x-cloak
            >
                <a href="/dashboard/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">Meu Perfil</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-slate-200 dark:hover:bg-slate-800">Configurações</a>
                <div class="border-t border-gray-100 my-1 dark:border-slate-800"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10">Sair</button>
                </form>
            </div>
        </div>
    </div>
</header>
