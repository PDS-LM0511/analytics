<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tienda')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('products.index') }}" class="text-xl font-bold tracking-tight text-indigo-700">Tienda</a>
            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="hover:text-indigo-700">Catálogo</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="hover:text-indigo-700">Carrito</a>
                    <a href="{{ route('orders.index') }}" class="hover:text-indigo-700">Mis pedidos</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-indigo-700">Perfil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hover:text-indigo-700" type="submit">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-700">Entrar</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700">Crear cuenta</a>
                @endauth
            </div>
        </nav>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
