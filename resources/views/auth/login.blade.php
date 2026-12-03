@extends('layouts.store')

@section('title', 'Iniciar sesión | Tienda')

@section('content')
    <div class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-8">
        <h1 class="mb-6 text-2xl font-bold">Iniciar sesión</h1>
        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
            @csrf
            <label class="flex flex-col gap-1 text-sm font-medium">Correo electrónico
                <input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="rounded-lg border-slate-300">
            </label>
            <label class="flex flex-col gap-1 text-sm font-medium">Contraseña
                <input name="password" type="password" required autocomplete="current-password" class="rounded-lg border-slate-300">
            </label>
            <label class="flex items-center gap-2 text-sm"><input name="remember" type="checkbox" value="1" class="rounded border-slate-300"> Recordarme</label>
            <button class="rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700" type="submit">Entrar</button>
        </form>
        <p class="mt-5 text-sm text-slate-600">¿No tienes cuenta? <a class="font-semibold text-indigo-700" href="{{ route('register') }}">Regístrate</a></p>
    </div>
@endsection
