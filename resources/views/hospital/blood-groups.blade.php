@extends('layouts.hospital')

@section('title', 'Grupos Sanguineos')

@section('content')
<h1 class="text-2xl font-black mb-4">Grupos Sanguineos Disponiveis (com permissao)</h1>

<form class="mb-4 grid md:grid-cols-[220px_1fr_auto] gap-2 items-center">
    <select name="blood_group" class="px-3 py-2 border rounded-lg">
        <option value="">Todos os grupos</option>
        @foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $group)
            <option value="{{ $group }}" @selected($bloodGroupFilter === $group)>{{ $group }}</option>
        @endforeach
    </select>
    <input
        id="hospital-blood-search"
        type="text"
        placeholder="Pesquisar por nome, email ou grupo..."
        class="px-3 py-2 border rounded-lg"
    >
    <button class="px-3 py-2 bg-slate-900 text-white rounded-lg text-sm">Filtrar</button>
</form>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-2 text-left">Nome</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Telefone</th>
                <th class="px-4 py-2 text-left">Grupo</th>
                <th class="px-4 py-2 text-left">Mensagem</th>
                <th class="px-4 py-2 text-left">Perfil</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr
                    class="border-t hospital-blood-row"
                    data-search="{{ mb_strtolower($user->name.' '.$user->email.' '.(($user->phone_country_code ?? '').' '.($user->phone_number ?? '')).' '.$user->blood_type) }}"
                >
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2">{{ trim(($user->phone_country_code ?? '').' '.($user->phone_number ?? '')) ?: '-' }}</td>
                    <td class="px-4 py-2 font-bold">{{ $user->blood_type }}</td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('chat.start') }}">
                            @csrf
                            <input type="hidden" name="seller_user_id" value="{{ $user->id }}">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold">
                                Mensagem
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-2">
                        <a href="{{ route('profile.public', $user) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">
                            Ver perfil
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Nenhum registro com permissao.</td></tr>
            @endforelse
            @if ($users->count() > 0)
                <tr id="hospital-blood-no-results" class="hidden">
                    <td colspan="6" class="px-4 py-6 text-center text-slate-500">Nenhum resultado para esta pesquisa.</td>
                </tr>
            @endif
        </tbody>
    </table>
    </div>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('hospital-blood-search');
        if (!input) return;

        const rows = Array.from(document.querySelectorAll('.hospital-blood-row'));
        const noResults = document.getElementById('hospital-blood-no-results');

        const applyFilter = () => {
            const term = (input.value || '').trim().toLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const text = (row.dataset.search || '').toLowerCase();
                const show = !term || text.includes(term);
                row.classList.toggle('hidden', !show);
                if (show) visible += 1;
            });

            if (noResults) {
                noResults.classList.toggle('hidden', visible !== 0);
            }
        };

        input.addEventListener('input', applyFilter);
    })();
</script>
@endpush
