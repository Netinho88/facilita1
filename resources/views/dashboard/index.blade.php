@extends('layouts.app')

@section('title', 'Visao Geral')

@php
    use Illuminate\Support\Str;

    $formatCurrency = static fn ($value) => 'AOA ' . number_format((float) $value, 2, ',', '.');
    $productImageUrl = static function ($product) {
        $image = $product->image ?? null;
        if (!$image) {
            return asset('assets/icons/facilita.svg');
        }
        if (Str::startsWith($image, ['http://', 'https://', '//'])) {
            return $image;
        }
        $clean = ltrim($image, '/');
        if (Str::startsWith($clean, 'storage/')) {
            return asset($clean);
        }
        return asset('storage/' . $clean);
    };
@endphp

@push('styles')
<style>
    :root {
        --brand: #ff7a00;
        --brand-soft: #fff3e8;
        --brand-dark: #e56700;
        --dashboard-card-bg: #ffffff;
        --dashboard-card-color: #0f172a;
        --dashboard-card-border: rgba(255, 122, 0, 0.15);
    }

    [data-theme='dark'] {
        --dashboard-card-bg: #1e293b;
        --dashboard-card-color: #f8fafc;
        --dashboard-card-border: rgba(255, 122, 0, 0.2);
    }

    .dashboard-container {
        padding: 1rem;
        background: radial-gradient(circle at 20% 0%, rgba(255, 122, 0, 0.08), transparent 40%);
    }

    @media (min-width: 768px) {
        .dashboard-container {
            padding: 1.5rem;
        }
    }

    @media (min-width: 1024px) {
        .dashboard-container {
            padding: 2rem;
        }
    }

    .dashboard-title {
        font-size: clamp(1.5rem, 4vw, 2.5rem);
        line-height: 1.2;
    }

    .dashboard-subtitle {
        font-size: clamp(0.9rem, 2.4vw, 1rem);
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }

    @media (min-width: 768px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1280px) {
        .dashboard-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    .dashboard-card {
        background: var(--dashboard-card-bg);
        color: var(--dashboard-card-color);
        border-radius: 1.2rem;
        border: 1px solid var(--dashboard-card-border);
        padding: 1.4rem;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }

    .dashboard-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--brand);
        opacity: 0.15;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.08);
        border-color: rgba(255, 122, 0, 0.4);
    }


    @media (max-width: 768px) {
        .dashboard-card {
            padding: 1rem;
        }
    }

    .dashboard-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        width: 100%;
    }

    @media (min-width: 640px) {
        .dashboard-actions {
            flex-direction: row;
            flex-wrap: wrap;
        }
    }

    .dashboard-pill-button {
        border-radius: 999px;
        padding: 0.7rem 1.3rem;
        font-weight: 600;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        width: 100%;
        transition: all 0.2s ease;
    }

    .dashboard-pill-button.primary {
        background: var(--brand);
        color: #ffffff;
    }

    .dashboard-pill-button.primary:hover {
        background: var(--brand-dark);
    }

    .dashboard-pill-button.secondary {
        background: var(--brand-soft);
        color: var(--brand);
    }

    .dashboard-pill-button.secondary:hover {
        background: #ffe1c6;
        color: var(--brand-dark);
    }

    @media (min-width: 640px) {
        .dashboard-pill-button {
            width: auto;
        }
    }


    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .horizontal-scroll {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding-bottom: 0.5rem;
        scroll-snap-type: x mandatory;
    }

    .horizontal-scroll > * {
        scroll-snap-align: start;
    }

    .card-highlight {
        background: linear-gradient(135deg, #ff7a00, #ff5200);
        color: #ffffff;
        border: none;
        box-shadow: 0 20px 45px rgba(255, 122, 0, 0.35);
    }

    .card-highlight::before {
        opacity: 0;
    }

    .timeline-icon {
        background: linear-gradient(135deg, #ff7a00, #ff5200);
        color: #ffffff;
    }

    .product-card {
        min-width: 220px;
        background: var(--brand-soft);
        border: 1px solid rgba(255, 122, 0, 0.15);
        border-radius: 1.5rem;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 18px rgba(255, 122, 0, 0.15);
    }
</style>
@endpush

@section('content')
<div class="dashboard-container max-w-7xl mx-auto space-y-8">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-xs uppercase tracking-[0.25em] text-gray-400">Resumo personalizado</p>
            <h1 class="dashboard-title font-black text-gray-900">Ola, {{ $user->name }}</h1>
            <p class="dashboard-subtitle text-gray-500 mt-2">Acompanhe o desempenho da sua conta, pedidos e empresas ao redor em tempo real.</p>
        </div>
        <div class="dashboard-actions">
            <button class="dashboard-pill-button secondary">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Ajustar filtros
            </button>
            <button class="dashboard-pill-button primary">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                Hoje: {{ now()->format('d M') }}
            </button>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Gasto (30 dias)</p>
                <span class="text-emerald-600 text-xs font-bold">{{ $spent30Days > 0 ? 'Em alta' : 'Novo' }}</span>
            </div>
            <p class="text-3xl font-black text-gray-900 mt-2">{{ $formatCurrency($spent30Days) }}</p>
            <p class="text-xs text-gray-500 mt-1">Total acumulado: {{ $formatCurrency($totalSpent) }}</p>
        </div>
        <div class="dashboard-card card-highlight">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-widest text-white/80">Pedidos em aberto</p>
                <i data-lucide="clock-4" class="w-5 h-5 text-white/80"></i>
            </div>
            <p class="text-3xl font-black mt-2">{{ $openOrdersCount }}</p>
            <p class="text-xs text-white/80 mt-1">{{ $deliveredOrders }} ja entregues</p>
        </div>
        <div class="dashboard-card">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Saldo da carteira</p>
                <a href="{{ route('wallet.index') }}" class="text-xs font-bold text-brand hover:underline">Acessar</a>
            </div>
            <p class="text-3xl font-black text-gray-900 mt-2">{{ $formatCurrency($walletBalance) }}</p>
            <div class="mt-3 flex flex-col sm:flex-row gap-2">
                <a href="{{ route('wallet.index') }}" class="flex-1 py-2 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 text-center hover:bg-gray-200 transition-colors">Depositar</a>
                <a href="{{ route('wallet.index') }}" class="flex-1 py-2 rounded-xl bg-brand text-white text-xs font-semibold text-center hover:bg-orange-600 transition-colors">Transferir</a>
            </div>
        </div>
        <div class="dashboard-card">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Empresas favoritas</p>
                <i data-lucide="bookmark" class="w-4 h-4 text-gray-400"></i>
            </div>
            <p class="text-3xl font-black text-gray-900 mt-2">{{ $favoriteCompaniesCount }}</p>
            <p class="text-xs text-gray-500 mt-1">Acompanhe promocoes e novidades personalizadas.</p>
        </div>
    </div>

    <div class="space-y-8 lg:space-y-0 lg:grid lg:grid-cols-3 lg:gap-8">
        <div class="space-y-8 lg:col-span-2">
            <div class="dashboard-card">
                <div class="flex items-center justify-between mb-5 gap-3 flex-wrap">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Atividades recentes</h2>
                        <p class="text-sm text-gray-500">Pedidos, favoritos e interacoes executadas por voce.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-3 py-1 rounded-full bg-brand-soft text-brand font-semibold">Mostrando {{ min($activityFeed->count(), 2) }} de {{ $activityFeed->count() }} registros</span>
                    </div>
                </div>
                <div class="relative md:pl-6">
                    <div class="hidden md:block absolute left-5 top-6 bottom-6 w-px bg-gray-100"></div>
                    <div class="space-y-6">
                        @forelse ($activityFeed->take(2) as $index => $activity)
                            <div class="flex flex-col md:flex-row gap-4 relative md:items-start">
                                <div class="flex items-center md:flex-col md:items-center shrink-0">
                                    <span class="timeline-icon w-10 h-10 rounded-2xl flex items-center justify-center shadow-md md:mb-2">
                                        <i data-lucide="{{ $activity['icon'] }}" class="w-4 h-4"></i>
                                    </span>
                                    @if($index < $activityFeed->count() - 1)
                                        <span class="hidden md:block flex-1 w-px bg-gray-100"></span>
                                    @endif
                                </div>
                                <div class="flex-1 bg-gray-50 rounded-2xl p-4">
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <h3 class="font-semibold text-gray-900">{{ $activity['title'] }}</h3>
                                        <span class="text-xs text-gray-500">{{ optional($activity['timestamp'])->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">{{ $activity['description'] }}</p>
                                    <div class="flex items-center justify-between mt-3 text-xs text-gray-500">
                                        <span class="font-semibold text-brand">{{ $activity['status'] }}</span>
                                        @if($activity['amount'])
                                            <span>{{ $formatCurrency($activity['amount']) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Sem registros ainda. Explore o marketplace para gerar atividade.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="dashboard-card">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-gray-900">Produtos mais comprados</h2>
                    <span class="text-xs text-gray-500">{{ $topProducts->count() }} itens</span>
                </div>
                <div class="horizontal-scroll">
                    @forelse ($topProducts as $item)
                        @php $product = $item->product; @endphp
                        <div class="product-card">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-white border border-gray-100 flex items-center justify-center">
                                    <i data-lucide="shopping-cart" class="w-5 h-5 text-brand"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 line-clamp-1">{{ $product->name ?? 'Produto' }}</p>
                                    <p class="text-xs text-gray-500">{{ optional($product->company)->company_name }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Quantidade</span>
                                <span class="font-bold text-gray-900">{{ $item->total_qty }}x</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Total</span>
                                <span class="font-bold text-gray-900">{{ $formatCurrency($item->total_amount) }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Nenhum dado ainda.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 p-6 rounded-3xl text-white shadow-xl overflow-hidden relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-3xl"></div>
                <div class="relative z-10 space-y-4">
                    <span class="text-xs uppercase tracking-[0.3em] text-white/80">Carteira Facilita</span>
                    <h3 class="text-3xl font-black">{{ $formatCurrency($walletBalance) }}</h3>
                    <p class="text-sm text-white/70">Saldo disponivel para compras instantaneas.</p>
                    <div class="flex gap-2 flex-col sm:flex-row">
                        <a href="{{ route('wallet.index') }}" class="flex-1 py-2 rounded-xl bg-white/10 text-white text-xs font-semibold text-center hover:bg-white/20 transition-colors">Ver detalhes</a>
                        <a href="{{ route('wallet.index') }}" class="flex-1 py-2 rounded-xl bg-white text-gray-900 text-xs font-semibold text-center hover:bg-gray-100 transition-colors">Adicionar saldo</a>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Produtos acompanhados</h2>
                    <a href="{{ route('companies.index') }}" class="text-xs font-semibold text-brand hover:underline">Marketplace</a>
                </div>
                <div class="space-y-4">
                    @forelse ($recentProducts as $product)
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gray-50 border border-gray-100 overflow-hidden">
                                <img src="{{ $productImageUrl($product) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" loading="lazy">
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900 line-clamp-1">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">{{ optional($product->company)->company_name }}</p>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $formatCurrency($product->price) }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Sem interacoes recentes. Explore novos produtos!</p>
                    @endforelse
                </div>
            </div>

            <div class="dashboard-card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Empresas proximas</h2>
                    @if($user->latitude && $user->longitude)
                        <span class="text-xs text-gray-500">Com base na sua localizacao</span>
                    @else
                        <a href="{{ route('profile.index') }}" class="text-xs font-semibold text-brand hover:underline">Informar localizacao</a>
                    @endif
                </div>
                <div class="space-y-4">
                    @forelse ($nearbyCompanies as $company)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $company->company_name }}</p>
                                <p class="text-xs text-gray-500">{{ $company->province }} • {{ number_format((float) $company->distance_km, 1, ',', '.') }} km</p>
                            </div>
                            <a href="{{ route('market.company.profile', $company) }}" class="px-3 py-1 rounded-full border border-gray-200 text-xs font-semibold text-gray-700 hover:border-brand hover:text-brand transition-colors">Ver loja</a>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Compartilhe sua localizacao para receber recomendacoes locais.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

