@extends('layouts.store')

@section('title', 'Crear cuenta | Tienda')

@section('content')
    <div class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-8">
        <h1 class="mb-6 text-2xl font-bold">Crear cuenta</h1>
        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
            @csrf
            <label class="flex flex-col gap-1 text-sm font-medium">Nombre
                <input name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="rounded-lg border-slate-300">
            </label>
            <label class="flex flex-col gap-1 text-sm font-medium">Correo electrónico
                <input name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="rounded-lg border-slate-300">
            </label>
            <label class="flex flex-col gap-1 text-sm font-medium">Contraseña
                <input name="password" type="password" required autocomplete="new-password" class="rounded-lg border-slate-300">
            </label>
            <label class="flex flex-col gap-1 text-sm font-medium">Confirmar contraseña
                <input name="password_confirmation" type="password" required autocomplete="new-password" class="rounded-lg border-slate-300">
            </label>
            <button class="rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700" type="submit">Registrarme</button>
        </form>
    </div>
@endsection
