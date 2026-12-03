@extends('layouts.store')

@section('title', 'Pedido #'.$order->id.' | Tienda')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold tracking-tight">Pedido #{{ $order->id }}</h1>
        <span class="rounded-full bg-indigo-50 px-4 py-2 font-semibold text-indigo-700">Estado: {{ ucfirst($order->status) }}</span>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-6">
        <div class="flex flex-col divide-y divide-slate-200">
            @foreach ($order->items as $item)
                <div class="flex justify-between gap-4 py-4">
                    <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                    <span>€{{ number_format((float) $item->unit_price * $item->quantity, 2) }}</span>
                </div>
            @endforeach
        </div>
        <div class="flex justify-between border-t border-slate-200 pt-4 text-lg font-bold">
            <span>Total</span>
            <span>€{{ $order->total }}</span>
        </div>
    </div>
@endsection
