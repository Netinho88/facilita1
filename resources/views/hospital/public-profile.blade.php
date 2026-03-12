@extends('layouts.public')

@section('title', $hospital->nome_oficial)

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/facilita-vida.css')) !!}
    {!! file_get_contents(resource_path('css/facilita-vida-dark.css')) !!}
</style>
@endpush

@section('content')
@include('components.frontend-assets', ['includeLeaflet' => true])

<div class="bg-gray-50 min-h-screen" x-data="{ sidebarOpen: false, pendingOrders: 0 }">
    @auth
        <div class="flex h-screen overflow-hidden">
            @include('components.sidebar')
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
                @include('components.navbar')
                <main class="w-full flex-grow p-6 mt-16">
                    @include('hospital.partials.public-profile-content')
                </main>
            </div>
        </div>
    @else
        <div class="py-8 px-4 sm:px-6 lg:px-8">
            @include('hospital.partials.public-profile-content')
        </div>
    @endauth
</div>

<script>
    (function () {
        const map = L.map('hospital-map').setView([{{ $hospital->latitude ?: -8.8383 }}, {{ $hospital->longitude ?: 13.2344 }}], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        L.marker([{{ $hospital->latitude ?: -8.8383 }}, {{ $hospital->longitude ?: 13.2344 }}]).addTo(map);
    })();
</script>
@auth
    <script>
        if (typeof window.navbarSearch !== 'function') {
            window.navbarSearch = function () {
                return {
                    query: '',
                    open: false,
                    loading: false,
                    results: { products: [], companies: [], users: [], needy: [], hospitals: [], blood: [], categories: [], entertainment: [] },
                    timer: null,
                    init() {
                        this.$watch('query', (value) => {
                            const q = (value || '').trim();
                            if (this.timer) clearTimeout(this.timer);
                            if (!q) {
                                this.results = { products: [], companies: [], users: [], needy: [], hospitals: [], blood: [], categories: [], entertainment: [] };
                                this.open = false;
                                return;
                            }
                            this.timer = setTimeout(async () => {
                                this.loading = true;
                                this.open = true;
                                try {
                                    const res = await fetch(`{{ route('search.global') }}?q=${encodeURIComponent(q)}`, {
                                        headers: { 'Accept': 'application/json' }
                                    });
                                    if (!res.ok) throw new Error('Falha na busca');
                                    const data = await res.json();
                                    this.results = data || { products: [], companies: [], users: [], needy: [], hospitals: [], blood: [], categories: [], entertainment: [] };
                                } catch (e) {
                                    this.results = { products: [], companies: [], users: [], needy: [], hospitals: [], blood: [], categories: [], entertainment: [] };
                                } finally {
                                    this.loading = false;
                                }
                            }, 250);
                        });
                    },
                    clear() {
                        this.query = '';
                        this.open = false;
                        this.results = { products: [], companies: [], users: [], needy: [], hospitals: [], blood: [], categories: [], entertainment: [] };
                    }
                };
            };
        }
    </script>
@endauth
@endsection
