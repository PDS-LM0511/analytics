@extends('layouts.store')

@section('title', $product->name.' | Tienda')

@section('content')
    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">&larr; Volver al catálogo</a>
    <div class="mt-6 grid gap-8 rounded-2xl border border-slate-200 bg-white p-6 md:grid-cols-2 md:p-10">
        <div>
            @if ($product->image)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" alt="{{ $product->name }}" class="max-h-[32rem] w-full rounded-xl object-cover">
            @else
                <div class="flex h-80 items-center justify-center rounded-xl bg-slate-100 text-slate-400">Sin imagen</div>
            @endif
        </div>
        <div class="flex flex-col items-start gap-5">
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">{{ $product->category->name }}</p>
            <h1 class="text-3xl font-bold tracking-tight">{{ $product->name }}</h1>
            <p class="leading-7 text-slate-600">{{ $product->description }}</p>
            <p class="text-2xl font-bold">€{{ $product->price }}</p>
            <p class="text-sm {{ $product->stock > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                {{ $product->stock > 0 ? "Disponibles: {$product->stock}" : 'Agotado' }}
            </p>
            @auth
                @if ($product->stock > 0)
                    <form method="POST" action="{{ route('cart.items.store', $product) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        <label class="flex flex-col gap-1 text-sm font-medium">
                            Cantidad
                            <input name="quantity" type="number" value="1" min="1" max="{{ $product->stock }}" class="w-24 rounded-lg border-slate-300">
                        </label>
                        <button class="rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-700" type="submit">Añadir al carrito</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-700">Inicia sesión para comprar</a>
            @endauth
        </div>
    </div>
@endsection
