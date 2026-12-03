@extends('layouts.store')

@section('title', 'Mis pedidos | Tienda')

@section('content')
    <h1 class="mb-6 text-3xl font-bold tracking-tight">Mis pedidos</h1>
    @if ($orders->isEmpty())
        <p class="rounded-xl border border-slate-200 bg-white p-8 text-center text-slate-600">Aún no has realizado ningún pedido.</p>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="divide-y divide-slate-200">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-3 p-5 hover:bg-slate-50">
                        <span class="font-semibold">Pedido #{{ $order->id }}</span>
                        <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700">{{ ucfirst($order->status) }}</span>
                        <span class="font-bold">€{{ $order->total }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection
