@extends('layouts.store')

@section('title', 'Carrito | Tienda')

@section('content')
    <h1 class="mb-6 text-3xl font-bold tracking-tight">Tu carrito</h1>
    @if ($cart->items->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-8 text-center">
            <p class="text-slate-600">Todavía no tienes productos en el carrito.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block font-semibold text-indigo-700">Explorar catálogo</a>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
            <div class="flex flex-col gap-4">
                @foreach ($cart->items as $item)
                    <article class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="font-semibold">{{ $item->product->name }}</h2>
                            <p class="mt-1 text-sm text-slate-600">€{{ $item->product->price }} por unidad</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input name="quantity" value="{{ $item->quantity }}" type="number" min="1" max="{{ $item->product->stock }}" class="w-20 rounded-lg border-slate-300">
                                <button class="text-sm font-semibold text-indigo-700" type="submit">Actualizar</button>
                            </form>
                            <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm font-semibold text-rose-700" type="submit">Quitar</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            <aside class="h-fit rounded-xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold">Resumen</h2>
                <p class="mt-4 flex justify-between border-t border-slate-200 pt-4 font-bold">
                    <span>Total</span>
                    <span>€{{ number_format($cart->items->sum(fn ($item) => (float) $item->product->price * $item->quantity), 2) }}</span>
                </p>
                <a href="{{ route('checkout') }}" class="mt-5 block rounded-lg bg-indigo-600 px-4 py-3 text-center font-semibold text-white hover:bg-indigo-700">Continuar al checkout</a>
            </aside>
        </div>
    @endif
@endsection
