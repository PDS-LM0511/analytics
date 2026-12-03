@extends('layouts.store')

@section('title', 'Mi perfil | Tienda')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-3xl font-bold tracking-tight">Mi perfil</h1>
        <section class="rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="mb-5 text-xl font-semibold">Datos de la cuenta</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="flex flex-col gap-5">
                @csrf
                @method('PATCH')
                <label class="flex flex-col gap-1 text-sm font-medium">Nombre
                    <input name="name" value="{{ old('name', $user->name) }}" required class="rounded-lg border-slate-300">
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">Correo electrónico
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required class="rounded-lg border-slate-300">
                </label>
                <div class="border-t border-slate-200 pt-5">
                    <h3 class="font-semibold">Cambiar contraseña (opcional)</h3>
                    <div class="mt-4 flex flex-col gap-4">
                        <label class="flex flex-col gap-1 text-sm font-medium">Contraseña actual
                            <input name="current_password" type="password" autocomplete="current-password" class="rounded-lg border-slate-300">
                        </label>
                        <label class="flex flex-col gap-1 text-sm font-medium">Nueva contraseña
                            <input name="password" type="password" autocomplete="new-password" class="rounded-lg border-slate-300">
                        </label>
                        <label class="flex flex-col gap-1 text-sm font-medium">Confirmar nueva contraseña
                            <input name="password_confirmation" type="password" autocomplete="new-password" class="rounded-lg border-slate-300">
                        </label>
                    </div>
                </div>
                <button class="self-start rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-700" type="submit">Guardar cambios</button>
            </form>
        </section>

        <section class="mt-6 rounded-xl border border-rose-200 bg-white p-6">
            <h2 class="text-xl font-semibold text-rose-800">Eliminar cuenta</h2>
            <p class="mt-2 text-sm text-slate-600">Al eliminar tu cuenta también se borrarán tus carritos y pedidos. Los eventos analíticos y errores conservarán sus datos sin asociarse a tu usuario.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 flex flex-col gap-4">
                @csrf
                @method('DELETE')
                <label class="flex flex-col gap-1 text-sm font-medium">Confirma tu contraseña
                    <input name="password" type="password" required autocomplete="current-password" class="rounded-lg border-slate-300">
                </label>
                <button class="self-start rounded-lg bg-rose-600 px-5 py-2.5 font-semibold text-white hover:bg-rose-700" type="submit">Eliminar cuenta</button>
            </form>
        </section>
    </div>
@endsection
