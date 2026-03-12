@extends('layouts.app')

@section('title', 'Home')
@section('requires_location', '1')

@section('content')
<div class="max-w-7xl mx-auto space-y-8" x-data="{ tab: 'todos' }">
    <section class="relative overflow-hidden rounded-3xl bg-brand text-white p-8 md:p-10 shadow-2xl shadow-orange-600/35 border border-orange-200/30 ring-1 ring-white/15">
        <div class="absolute -top-12 -right-8 w-64 h-64 bg-white/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-16 -left-4 w-72 h-72 bg-orange-900/25 rounded-full blur-3xl"></div>

        <div class="relative grid md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 border border-white/35 text-xs font-bold tracking-wide text-white/95 backdrop-blur">
                    <i data-lucide="newspaper" class="w-3.5 h-3.5"></i>
                    FEED FACILITA
                </span>
                <h1 class="text-3xl md:text-5xl font-black leading-tight text-white drop-shadow-sm">Noticias que conectam ajuda, servicos e oportunidades.</h1>
                <p class="text-white/90 text-sm md:text-base max-w-xl">
                    Acompanhe em tempo real quem precisa de apoio, pedidos de sangue, empresas proximas e pessoas oferecendo servicos.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-orange-600/85 p-4 border border-orange-200/50 ring-1 ring-white/15 text-white shadow-lg shadow-orange-900/20">
                    <p class="text-xs uppercase tracking-wider text-white/85">Alertas urgentes</p>
                    <p class="text-2xl font-black mt-1 text-white">12</p>
                    <p class="text-xs text-white/85 mt-1">neste momento</p>
                </div>
                <div class="rounded-2xl bg-orange-600/85 p-4 border border-orange-200/50 ring-1 ring-white/15 text-white shadow-lg shadow-orange-900/20">
                    <p class="text-xs uppercase tracking-wider text-white/85">Novos servicos</p>
                    <p class="text-2xl font-black mt-1 text-white">7</p>
                    <p class="text-xs text-white/85 mt-1">proximos de voce</p>
                </div>
                <div class="rounded-2xl bg-orange-600/85 p-4 border border-orange-200/50 ring-1 ring-white/15 col-span-2 text-white shadow-lg shadow-orange-900/20">
                    <p class="text-xs uppercase tracking-wider text-white/85">Bem-vindo</p>
                    <p class="text-lg font-bold mt-1 text-white">{{ session('fake_user_name', 'Usuario') }}</p>
                    <p class="text-xs text-white/85 mt-1">Explore o feed e acesse qualquer area com um toque.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-wrap gap-2">
        <button @click="tab='todos'" :class="tab === 'todos' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-600 border-gray-200'" class="px-4 py-2 rounded-full border text-sm font-bold transition-colors">Todos</button>
        <button @click="tab='necessitados'" :class="tab === 'necessitados' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-600 border-gray-200'" class="px-4 py-2 rounded-full border text-sm font-bold transition-colors">Necessitados</button>
        <button @click="tab='sangue'" :class="tab === 'sangue' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-600 border-gray-200'" class="px-4 py-2 rounded-full border text-sm font-bold transition-colors">Doacao de Sangue</button>
        <button @click="tab='empresas'" :class="tab === 'empresas' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-600 border-gray-200'" class="px-4 py-2 rounded-full border text-sm font-bold transition-colors">Empresas Proximas</button>
        <button @click="tab='servicos'" :class="tab === 'servicos' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-600 border-gray-200'" class="px-4 py-2 rounded-full border text-sm font-bold transition-colors">Prestadores de Servico</button>
    </section>

    <div class="grid lg:grid-cols-3 gap-6">
        <section class="lg:col-span-2 space-y-4">
            @php
                $needyHighlight = ($needyUsers ?? collect())->first();
            @endphp
            <article x-show="tab === 'todos' || tab === 'necessitados'" x-transition class="bg-white rounded-3xl border border-rose-100 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold text-rose-600 uppercase">Necessitados</p>
                        <h3 class="text-lg font-bold text-gray-900 mt-1">
                            {{ $needyHighlight?->name ? ($needyHighlight->name . ' precisa de ajuda') : 'Familia precisa de cesta basica e apoio financeiro' }}
                        </h3>
                        <p class="text-sm text-gray-600 mt-2">
                            {{ $needyHighlight?->description ? \Illuminate\Support\Str::limit($needyHighlight->description, 60) : 'Bairro Cazenga, Luanda • Publicado ha 24 min' }}
                        </p>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg bg-rose-50 text-rose-600">Urgente</span>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('needy.index') }}" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 transition-colors">Ajudar agora</a>
                    <button class="px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">Partilhar</button>
                </div>
            </article>

            <article x-show="tab === 'todos' || tab === 'sangue'" x-transition class="bg-white rounded-3xl border border-red-100 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold text-red-600 uppercase">Doacao de Sangue</p>
                        <h3 class="text-lg font-bold text-gray-900 mt-1">Hospital Josina Machel precisa de doadores O-</h3>
                        <p class="text-sm text-gray-600 mt-2">Maianga, Luanda • Publicado ha 10 min</p>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg bg-red-50 text-red-600">Critico</span>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('blood.index') }}" class="px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition-colors">Quero doar</a>
                    <button class="px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">Ver detalhes</button>
                </div>
            </article>

            @forelse (($companyProducts ?? collect())->take(3) as $product)
                <article x-show="tab === 'todos' || tab === 'empresas'" x-transition class="bg-white rounded-3xl border border-blue-100 p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-blue-600 uppercase">Empresas</p>
                            <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-600 mt-2">
                                {{ optional($product->company)->company_name ?? 'Empresa' }} • AOA {{ number_format($product->price, 2, ',', '.') }}
                            </p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-lg bg-blue-50 text-blue-600">
                            {{ optional(optional($product->company)->category)->name ?? 'Produto' }}
                        </span>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @if ($product->company)
                            <a href="{{ route('market.company.profile', $product->company) }}?produto={{ $product->id }}" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition-colors">Ver empresa</a>
                        @endif
                        <a href="{{ route('companies.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">Ver mais produtos</a>
                    </div>
                </article>
            @empty
                <article x-show="tab === 'todos' || tab === 'empresas'" x-transition class="bg-white rounded-3xl border border-blue-100 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Ainda nao existem produtos cadastrados por empresas.</p>
                </article>
            @endforelse

            @forelse (($recentUsers ?? collect())->take(3) as $user)
                <article x-show="tab === 'todos'" x-transition class="bg-white rounded-3xl border border-indigo-100 p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-indigo-600 uppercase">Usuarios</p>
                            <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-600 mt-2">{{ $user->email }}</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-lg bg-indigo-50 text-indigo-600">
                            {{ ucfirst($user->type ?? 'user') }}
                        </span>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('profile.public', $user) }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 transition-colors">
                            Ver perfil
                        </a>
                        <a href="{{ route('profile.public', $user) }}" class="px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                            Seguir
                        </a>
                    </div>
                </article>
            @empty
                <article x-show="tab === 'todos'" x-transition class="bg-white rounded-3xl border border-indigo-100 p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Nenhum usuario recente encontrado.</p>
                </article>
            @endforelse

            <article x-show="tab === 'todos' || tab === 'servicos'" x-transition class="bg-white rounded-3xl border border-amber-100 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold text-amber-600 uppercase">Prestadores de Servico</p>
                        <h3 class="text-lg font-bold text-gray-900 mt-1">Canalizador disponivel para atendimento em domicilio</h3>
                        <p class="text-sm text-gray-600 mt-2">Talatona, Luanda • Avaliacao 4.9 • Publicado ha 1h</p>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg bg-amber-50 text-amber-700">Servico local</span>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('companies.index') }}" class="px-4 py-2 rounded-xl bg-amber-500 text-white text-sm font-bold hover:bg-amber-600 transition-colors">Contactar</a>
                    <button class="px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">Ver perfil</button>
                </div>
            </article>
        </section>

        <aside class="space-y-6">
            <div class="bg-white rounded-3xl border border-gray-100 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Atalhos rapidos</h3>
                <div class="space-y-2">
                    <a href="{{ route('needy.index') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 text-sm font-semibold text-gray-700">
                        Necessitados <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('blood.index') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 text-sm font-semibold text-gray-700">
                        Doacao de Sangue <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('companies.index') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 text-sm font-semibold text-gray-700">
                        Empresas e Servicos <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('wallet.index') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 text-sm font-semibold text-gray-700">
                        Carteira Digital <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

           <div class="bg-gradient-to-br from-gray-900 to-gray-700 rounded-3xl p-6 text-white shadow-xl">
                <p class="text-xs uppercase tracking-wider text-gray-300">Destaque do dia</p>
                <h3 class="text-xl font-bold mt-1">Rede local ativa</h3>
                <p class="text-sm text-gray-300 mt-2">32 novos anuncios entre ajuda social, doacao e servicos nas ultimas 24h.</p>
            </div>
        </aside>
    </div>
</div>
@endsection
