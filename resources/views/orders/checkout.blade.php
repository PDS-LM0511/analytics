@extends('layouts.store')

@section('title', 'Confirmar pedido | Tienda')

@section('content')
    <h1 class="mb-6 text-3xl font-bold tracking-tight">Confirmar pedido</h1>
    <div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-6">
        <div class="flex flex-col divide-y divide-slate-200">
            @foreach ($cart->items as $item)
                <div class="flex justify-between gap-4 py-4">
                    <span>{{ $item->product->name }} <span class="text-slate-500">× {{ $item->quantity }}</span></span>
                    <span class="font-semibold">€{{ number_format((float) $item->product->price * $item->quantity, 2) }}</span>
                </div>
            @endforeach
        </div>
        <div class="flex justify-between border-t border-slate-200 pt-4 text-lg font-bold">
            <span>Total</span>
            <span>€{{ number_format($cart->items->sum(fn ($item) => (float) $item->product->price * $item->quantity), 2) }}</span>
        </div>
        <form method="POST" action="{{ route('checkout.store') }}" class="mt-6">
            @csrf
            <button class="w-full rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700" type="submit">Realizar pedido</button>
        </form>
    </div>
@endsection
