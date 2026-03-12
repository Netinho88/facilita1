@extends('layouts.app')

@section('title', 'Doação de Sangue')

@section('requires_location', '1')
@section('content')
<div class="max-w-5xl mx-auto space-y-8" x-data="{ activeTab: 'donate', bloodType: null }">
    
    <!-- Hero Banner -->
    <div class="bg-red-50 rounded-3xl p-8 border border-red-100 flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="space-y-4">
            <div class="inline-flex items-center gap-2 bg-white px-3 py-1 rounded-full text-xs font-bold text-red-600 shadow-sm">
                <i data-lucide="droplet" class="w-3 h-3 fill-current"></i> Salve Vidas
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Banco de Sangue Digital</h2>
            <p class="text-gray-600 max-w-lg">
                Conectamos doadores compatíveis com quem mais precisa. Sua doação pode salvar até 4 vidas.
            </p>
            <div class="flex gap-4 pt-2">
                <button 
                    @click="activeTab = 'donate'"
                    :class="activeTab === 'donate' ? 'bg-red-600 text-white shadow-red-200' : 'bg-white text-gray-600 hover:bg-red-50'"
                    class="px-6 py-2 rounded-full font-bold text-sm transition-all shadow-sm"
                >
                    Quero Doar
                </button>
                <button 
                    @click="activeTab = 'request'"
                    :class="activeTab === 'request' ? 'bg-red-600 text-white shadow-red-200' : 'bg-white text-gray-600 hover:bg-red-50'"
                    class="px-6 py-2 rounded-full font-bold text-sm transition-all shadow-sm"
                >
                    Preciso de Sangue
                </button>
            </div>
        </div>
        
        <div class="relative w-32 h-32 md:w-48 md:h-48 flex-shrink-0 flex items-center justify-center">
             <div class="absolute inset-0 bg-red-200 rounded-full opacity-20 animate-pulse"></div>
             <i data-lucide="droplet" class="w-16 h-16 text-red-600 fill-red-600"></i>
        </div>
    </div>

    <!-- Filters -->
    <div>
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="filter" class="w-4 h-4"></i> Filtrar por Tipo Sanguíneo
        </h3>
        <div class="flex flex-wrap gap-3">
            <button
                @click="bloodType = null"
                :class="bloodType === null ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-500 border-gray-200 hover:border-gray-400'"
                class="w-12 h-12 rounded-xl flex items-center justify-center font-bold text-sm transition-all border-2"
            >
                Todos
            </button>
            @foreach(["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"] as $type)
                <button
                    @click="bloodType = '{{ $type }}'"
                    :class="bloodType === '{{ $type }}' ? 'bg-red-600 text-white border-red-600 shadow-lg shadow-red-200' : 'bg-white text-gray-600 border-gray-200 hover:border-red-200 hover:text-red-600'"
                    class="w-12 h-12 rounded-xl flex items-center justify-center font-bold text-sm transition-all border-2"
                >
                    {{ $type }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Requests List -->
    <div class="space-y-4">
        <h3 class="text-lg font-bold text-gray-800 mb-2">Pedidos Recentes</h3>
        
        <div class="grid md:grid-cols-2 gap-6">
            @php
                $requests = [
                    ['name' => 'Hospital Josina Machel', 'type' => 'O+', 'urgency' => 'Alta', 'donors' => 2, 'needed' => 5],
                    ['name' => 'Clínica Girassol', 'type' => 'AB-', 'urgency' => 'Média', 'donors' => 4, 'needed' => 10],
                    ['name' => 'Centro de Saúde Viana', 'type' => 'B+', 'urgency' => 'Baixa', 'donors' => 12, 'needed' => 50],
                ];
            @endphp

            @foreach($requests as $req)
                <div 
                    x-show="!bloodType || bloodType === '{{ $req['type'] }}'"
                    class="bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-lg transition-all group relative overflow-hidden"
                    x-transition
                >
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $req['urgency'] === 'Alta' ? 'bg-red-600' : ($req['urgency'] === 'Média' ? 'bg-orange-500' : 'bg-green-500') }}"></div>

                    <div class="flex justify-between items-start mb-4 pl-2">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold px-2 py-0.5 rounded-full uppercase {{ $req['urgency'] === 'Alta' ? 'bg-red-50 text-red-600' : 'bg-orange-50 text-orange-600' }}">
                                    Urgência {{ $req['urgency'] }}
                                </span>
                            </div>
                            <h4 class="font-bold text-lg text-gray-900">{{ $req['name'] }}</h4>
                        </div>
                        <div class="flex flex-col items-center justify-center w-14 h-14 bg-red-50 rounded-2xl border border-red-100">
                            <span class="text-xs font-medium text-red-400">Tipo</span>
                            <span class="text-xl font-black text-red-600">{{ $req['type'] }}</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-3 mb-4 ml-2">
                        <div class="flex justify-between text-xs font-medium text-gray-500 mb-1">
                            <span>Doadores encontrados</span>
                            <span>{{ $req['donors'] }} de {{ $req['needed'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ ($req['donors'] / $req['needed']) * 100 }}%"></div>
                        </div>
                    </div>

                    <div class="pl-2">
                        <button class="w-full bg-white border-2 border-red-600 text-red-600 py-2.5 rounded-xl font-bold hover:bg-red-600 hover:text-white transition-all flex items-center justify-center gap-2">
                            <i data-lucide="phone" class="w-4 h-4"></i> Contactar para Doar
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
