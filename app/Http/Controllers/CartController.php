<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->cartFor($request)->load('items.product');

        return view('cart.index', ['cart' => $cart]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $quantity = $validated['quantity'] ?? 1;

        DB::transaction(function () use ($request, $product, $quantity): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);

            if (! $lockedProduct->is_active || $lockedProduct->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'No hay stock suficiente para la cantidad solicitada.',
                ]);
            }

            $cart = $this->cartFor($request);
            $item = $cart->items()
                ->where('product_id', $lockedProduct->id)
                ->lockForUpdate()
                ->first();
            $newQuantity = ($item?->quantity ?? 0) + $quantity;

            if ($newQuantity > $lockedProduct->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'La cantidad total supera el stock disponible.',
                ]);
            }

            $cart->items()->updateOrCreate(
                ['product_id' => $lockedProduct->id],
                ['quantity' => $newQuantity],
            );
        });

        AnalyticsService::track('cart_added', $product->id, ['quantity' => $quantity]);

        return to_route('cart.index')->with('status', 'Producto añadido al carrito.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
        $item = $this->ownedItem($request, $cartItem);

        DB::transaction(function () use ($item, $validated): void {
            $product = Product::query()->lockForUpdate()->findOrFail($item->product_id);

            if ($validated['quantity'] > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'La cantidad supera el stock disponible.',
                ]);
            }

            $item->update(['quantity' => $validated['quantity']]);
        });

        return to_route('cart.index')->with('status', 'Carrito actualizado.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->ownedItem($request, $cartItem)->delete();

        return to_route('cart.index')->with('status', 'Producto eliminado del carrito.');
    }

    private function cartFor(Request $request): Cart
    {
        return $request->user()->cart()->firstOrCreate([]);
    }

    private function ownedItem(Request $request, CartItem $cartItem): CartItem
    {
        return CartItem::query()
            ->whereKey($cartItem->id)
            ->whereHas('cart', fn (Builder $query) => $query->where('user_id', $request->user()->id))
            ->firstOrFail();
    }
}
