@extends('layouts.app')

@section('title', 'Necessitados')
@section('requires_location', '1')

@section('content')
<div class="max-w-6xl mx-auto space-y-8" x-data="{ selectedCategory: 'Todos' }">
    
    <!-- Stats -->
    <div class="grid md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-brand to-orange-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl">
                    <i data-lucide="heart-handshake" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <div class="text-3xl font-bold">1,240</div>
                    <div class="text-sm opacity-90">Vidas impactadas</div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm flex items-center gap-4">
            <div class="p-3 bg-green-50 rounded-xl">
                <i data-lucide="gift" class="w-6 h-6 text-green-600"></i>
            </div>
            <div>
                <div class="text-3xl font-bold text-gray-800">Kz 4.5M</div>
                <div class="text-sm text-gray-500">Doados em dinheiro</div>
            </div>
        </div>
         <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm flex items-center gap-4">
            <div class="p-3 bg-blue-50 rounded-xl">
                <i data-lucide="package" class="w-6 h-6 text-blue-600"></i>
            </div>
            <div>
                <div class="text-3xl font-bold text-gray-800">850+</div>
                <div class="text-sm text-gray-500">Cestas básicas</div>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="w-full lg:w-64 flex-shrink-0 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-gray-100 sticky top-4">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="filter" class="w-5 h-5"></i> Filtros
                </h3>
                
                <div class="space-y-2">
                    @foreach(["Todos", "Alimentos", "Saúde", "Roupas", "Financeiro", "Educação", "Abrigo"] as $cat)
                        <button
                            @click="selectedCategory = '{{ $cat }}'"
                            :class="selectedCategory === '{{ $cat }}' ? 'bg-brand text-white shadow-md shadow-orange-200' : 'text-gray-600 hover:bg-gray-50'"
                            class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-medium transition-all flex justify-between items-center"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Feed -->
        <div class="flex-1 space-y-6">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">Pedidos de Ajuda</h2>
                <button class="bg-gray-900 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:bg-gray-800 transition-colors shadow-lg shadow-gray-200 flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i> Pedir Ajuda
                </button>
            </div>

            @foreach($posts as $post)
                <div 
                    x-show="selectedCategory === 'Todos' || selectedCategory === '{{ $post['category'] }}'"
                    class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                    x-data="{ expanded: false }"
                    x-transition
                >
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-500">
                                    {{ substr($post['name'], 0, 1) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $post['name'] }}</h3>
                                    <div class="text-xs text-gray-500">Luanda • 2h atrás</div>
                                </div>
                            </div>
                            <span class="text-xs font-bold px-3 py-1 rounded-full border {{ $post['urgency'] === 'Alta' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-green-50 text-green-600 border-green-100' }}">
                                {{ $post['urgency'] }}
                            </span>
                        </div>

                        <div class="mb-4">
                            <h4 class="font-bold text-lg text-gray-800 mb-2">{{ $post['title'] }}</h4>
                            <p class="text-gray-600 text-sm">Descrição detalhada do pedido de ajuda...</p>
                        </div>

                        @if($post['target'])
                            <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-100">
                                <div class="flex justify-between items-end mb-2">
                                    <div>
                                        <span class="text-2xl font-bold text-brand">Kz {{ number_format($post['raised']) }}</span>
                                        <span class="text-xs text-gray-400 ml-2">de Kz {{ number_format($post['target']) }}</span>
                                    </div>
                                    <span class="text-sm font-bold text-gray-600">{{ round(($post['raised'] / $post['target']) * 100) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-brand h-full rounded-full" style="width: {{ ($post['raised'] / $post['target']) * 100 }}%"></div>
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-4">
                            <button class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-colors">
                                <i data-lucide="share-2" class="w-4 h-4"></i> Partilhar
                            </button>
                            <button 
                                @click="expanded = !expanded"
                                class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-brand text-white font-bold hover:bg-orange-600 transition-colors shadow-lg shadow-orange-200"
                            >
                                <i data-lucide="heart" class="w-4 h-4 fill-current"></i> Ajudar Agora
                            </button>
                        </div>

                        <div x-show="expanded" x-collapse class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="space-y-3" x-data="{ showDonate: false, amount: '' }">
                                <button type="button" @click="showDonate = !showDonate" class="w-full flex flex-col items-center justify-center p-4 rounded-xl bg-gray-50 hover:bg-green-50 hover:text-green-700 transition-colors border border-gray-100 hover:border-green-200">
                                    <i data-lucide="dollar-sign" class="w-5 h-5 mb-1 text-green-600"></i>
                                    <span class="text-sm font-bold">Doar Dinheiro</span>
                                </button>
                                <form method="POST" action="{{ route('needy.donate', $post['id']) }}" x-show="showDonate" x-cloak class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-2" data-wallet-form data-wallet-always>
                                    @csrf
                                    <input type="hidden" name="wallet_pin" value="">
                                    <input type="number" step="0.01" min="1" name="amount" x-model="amount" placeholder="Valor (AOA)" class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand">
                                    <button type="submit" class="px-3 py-2 rounded-lg bg-brand text-white text-xs font-bold hover:bg-orange-600">
                                        Doar
                                    </button>
                                </form>
                            </div>
                            <button class="flex flex-col items-center justify-center p-4 rounded-xl bg-gray-50 hover:bg-blue-50 hover:text-blue-700 transition-colors border border-gray-100 hover:border-blue-200">
                                <i data-lucide="package" class="w-5 h-5 mb-1 text-blue-600"></i>
                                <span class="text-sm font-bold">Doar Bens</span>
                            </button>
                            <button class="flex flex-col items-center justify-center p-4 rounded-xl bg-gray-50 hover:bg-purple-50 hover:text-purple-700 transition-colors border border-gray-100 hover:border-purple-200">
                                <i data-lucide="message-circle" class="w-5 h-5 mb-1 text-purple-600"></i>
                                <span class="text-sm font-bold">Mensagem</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection




