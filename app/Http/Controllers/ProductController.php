<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,name'],
        ]);

        $query = Product::query()
            ->where('is_active', true)
            ->with('category');

        if (filled($validated['q'] ?? null)) {
            $term = $validated['q'];
            $query->where(function ($query) use ($term): void {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $query
            ->when(
                filled($validated['category_id'] ?? null),
                fn ($query) => $query->where('category_id', $validated['category_id']),
            )
            ->when(
                filled($validated['min_price'] ?? null),
                fn ($query) => $query->where('price', '>=', $validated['min_price']),
            )
            ->when(
                filled($validated['max_price'] ?? null),
                fn ($query) => $query->where('price', '<=', $validated['max_price']),
            );

        $sort = $validated['sort'] ?? 'latest';

        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'name' => $query->orderBy('name')->orderBy('id'),
            default => $query->latest('id'),
        };

        if (array_intersect(['q', 'category_id', 'min_price', 'max_price', 'sort'], array_keys($request->query())) !== []) {
            AnalyticsService::track('product_searched', metadata: [
                'term' => $validated['q'] ?? null,
                'filters' => [
                    'category_id' => $validated['category_id'] ?? null,
                    'min_price' => $validated['min_price'] ?? null,
                    'max_price' => $validated['max_price'] ?? null,
                    'sort' => $sort,
                ],
            ]);
        }

        return view('products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $validated,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        AnalyticsService::track('product_viewed', $product->id);

        return view('products.show', ['product' => $product->load('category')]);
    }
}
