<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facilita - Recuperar senha</title>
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
            <h1 class="text-2xl font-bold text-gray-900">Recuperar senha</h1>
            <p class="mt-2 text-sm text-gray-600">
                Informe o seu email e enviaremos um link para redefinir a senha.
            </p>

            <x-auth-session-status class="mt-4 mb-4" :status="session('status')" />

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-brand focus:ring-brand"
                    >
                </div>

                <button type="submit" class="w-full rounded-xl bg-brand text-white font-bold py-3 hover:bg-orange-600 transition-colors">
                    Enviar link de recuperacao
                </button>
            </form>

            <div class="mt-4 text-center">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-brand hover:underline">
                    Voltar para login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
