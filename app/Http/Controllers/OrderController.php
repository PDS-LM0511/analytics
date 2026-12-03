<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function checkout(Request $request): View|RedirectResponse
    {
        $cart = $request->user()->cart()->with('items.product')->first();

        if (! $cart || $cart->items->isEmpty()) {
            return to_route('cart.index')->withErrors(['cart' => 'El carrito está vacío.']);
        }

        AnalyticsService::track('checkout_started');

        return view('orders.checkout', ['cart' => $cart]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $order = DB::transaction(function () use ($user): Order {
            $cart = Cart::query()
                ->where('user_id', $user->id)
                ->with('items')
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'El carrito está vacío.']);
            }

            $items = [];
            $total = 0;

            foreach ($cart->items as $cartItem) {
                $product = Product::query()->lockForUpdate()->find($cartItem->product_id);

                if (! $product || ! $product->is_active || $product->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Uno o más productos ya no tienen stock suficiente.',
                    ]);
                }

                $total += (float) $product->price * $cartItem->quantity;
                $items[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $product->price,
                ];
            }

            $order = $user->orders()->create([
                'total' => number_format($total, 2, '.', ''),
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            $cart->items()->delete();

            return $order->load('items');
        });

        foreach ($order->items as $item) {
            AnalyticsService::track('order_completed', $item->product_id, [
                'order_id' => $order->id,
                'price' => $item->unit_price,
            ]);
        }

        return to_route('orders.show', $order)->with('status', 'Pedido realizado correctamente.');
    }

    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        $order = $request->user()->orders()
            ->with('items.product')
            ->findOrFail($order->id);

        return view('orders.show', ['order' => $order]);
    }
}
