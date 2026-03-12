<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facilita - Redefinir senha</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    @include('components.frontend-assets', ['allowDarkMode' => false])
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#FF6B00', 50: '#fff7ed', 600: '#ea580c' }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-orange-50/40 flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-xl">
        <a href="/" class="inline-flex items-center gap-3 text-brand font-extrabold text-2xl">
            <img src="{{ asset('favicon.svg') }}" alt="Facilita" class="h-10 w-10">
            <span>FACILITA</span>
        </a>
        <div class="mt-4 rounded-2xl border border-orange-100 bg-white shadow-xl shadow-orange-900/5 p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900">Redefinir senha</h1>
            <p class="mt-2 text-sm text-gray-600">
                Defina uma nova senha para acessar sua conta.
            </p>

            @if ($errors->any())
                <div class="mt-4 mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
                        required
                        autofocus
                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-brand focus:ring-brand"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Nova senha</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-brand focus:ring-brand"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar senha</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-brand focus:ring-brand"
                    >
                </div>

                <button type="submit" class="w-full rounded-xl bg-brand text-white font-bold py-3 hover:bg-orange-600 transition-colors">
                    Redefinir senha
                </button>
            </form>
        </div>
    </div>
</body>
</html>
