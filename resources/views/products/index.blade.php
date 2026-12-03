@extends('layouts.store')

@section('title', 'Catálogo | Tienda')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight">Catálogo</h1>
        <p class="mt-2 text-slate-600">Encuentra productos para tu día a día.</p>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="mb-8 grid gap-4 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
        <label class="flex flex-col gap-1 text-sm lg:col-span-2">
            <span class="font-medium">Buscar</span>
            <input name="q" value="{{ $filters['q'] ?? '' }}" type="search" placeholder="Producto o descripción" class="rounded-lg border-slate-300">
        </label>
        <label class="flex flex-col gap-1 text-sm">
            <span class="font-medium">Categoría</span>
            <select name="category_id" class="rounded-lg border-slate-300">
                <option value="">Todas</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-1 text-sm">
            <span class="font-medium">Precio mínimo</span>
            <input name="min_price" value="{{ $filters['min_price'] ?? '' }}" type="number" min="0" step="0.01" class="rounded-lg border-slate-300">
        </label>
        <label class="flex flex-col gap-1 text-sm">
            <span class="font-medium">Precio máximo</span>
            <input name="max_price" value="{{ $filters['max_price'] ?? '' }}" type="number" min="0" step="0.01" class="rounded-lg border-slate-300">
        </label>
        <label class="flex flex-col gap-1 text-sm">
            <span class="font-medium">Ordenar</span>
            <select name="sort" class="rounded-lg border-slate-300">
                <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Más recientes</option>
                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Precio: menor primero</option>
                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Precio: mayor primero</option>
                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nombre</option>
            </select>
        </label>
        <div class="flex gap-3 sm:col-span-2 lg:col-span-6">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-700" type="submit">Aplicar filtros</button>
            <a class="rounded-lg border border-slate-300 px-5 py-2.5 font-semibold hover:bg-slate-50" href="{{ route('products.index') }}">Limpiar</a>
        </div>
    </form>

    @if ($products->isEmpty())
        <p class="rounded-xl border border-slate-200 bg-white p-8 text-center text-slate-600">No hay productos que coincidan con tu búsqueda.</p>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($products as $product)
                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    @if ($product->image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    @else
                        <div class="flex h-48 items-center justify-center bg-slate-100 text-sm text-slate-400">Sin imagen</div>
                    @endif
                    <div class="flex flex-col gap-3 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ $product->category->name }}</p>
                        <h2 class="text-lg font-semibold">{{ $product->name }}</h2>
                        <p class="line-clamp-2 text-sm text-slate-600">{{ $product->description }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold">€{{ $product->price }}</span>
                            <a class="font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('products.show', $product->slug) }}">Ver producto</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
@endsection
