<?php

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('filters the catalog and records the search term and filters', function () {
    $category = Category::factory()->create();
    $product = Product::factory()->for($category)->create([
        'name' => 'Lámpara de escritorio',
        'slug' => 'lampara-de-escritorio',
        'price' => '35.00',
    ]);

    $response = $this->get(route('products.index', [
        'q' => 'Lámpara',
        'category_id' => $category->id,
        'min_price' => 20,
        'max_price' => 40,
        'sort' => 'price_asc',
    ]));

    $response->assertOk()->assertSee('Lámpara de escritorio');

    $analytic = Analytic::query()->where('event_key', 'product_searched')->firstOrFail();
    expect($analytic->metadata)->toBe([
        'term' => 'Lámpara',
        'filters' => [
            'category_id' => (string) $category->id,
            'min_price' => '20',
            'max_price' => '40',
            'sort' => 'price_asc',
        ],
    ]);
    expect($analytic->product_id)->toBeNull();
});

it('redirects guests away from the cart', function () {
    $this->get(route('cart.index'))->assertRedirect(route('login'));
});

it('creates an order, reduces stock and records each funnel event', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->for($category)->create([
        'price' => '12.50',
        'stock' => 5,
    ]);

    $this->actingAs($user)
        ->post(route('cart.items.store', $product), ['quantity' => 2])
        ->assertRedirect(route('cart.index'));

    $this->get(route('checkout'))->assertOk();

    $response = $this->post(route('checkout.store'));
    $order = Order::query()->firstOrFail();

    $response->assertRedirect(route('orders.show', $order));
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $user->id,
        'total' => '25.00',
        'status' => 'pending',
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => '12.50',
    ]);
    expect($product->fresh()->stock)->toBe(3);
    $this->assertDatabaseCount('cart_items', 0);
    expect(Analytic::query()->whereIn('event_key', [
        'cart_added',
        'checkout_started',
        'order_completed',
    ])->count())->toBe(3);
    expect(Analytic::query()->where('event_key', 'order_completed')->firstOrFail()->metadata)
        ->toBe(['order_id' => $order->id, 'price' => '12.50']);
});

it('does not create an order or clear the cart when stock changes before checkout', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 3]);

    $this->actingAs($user)
        ->post(route('cart.items.store', $product), ['quantity' => 2])
        ->assertRedirect(route('cart.index'));

    $product->update(['stock' => 1]);

    $this->from(route('checkout'))
        ->post(route('checkout.store'))
        ->assertSessionHasErrors('cart');

    $this->assertDatabaseCount('orders', 0);
    $this->assertDatabaseCount('cart_items', 1);
    expect($product->fresh()->stock)->toBe(1);
    expect(Analytic::query()->where('event_key', 'order_completed')->count())->toBe(0);
});

it('deletes an account and anonymizes its analytics attribution', function () {
    $user = User::factory()->create();
    $analytic = Analytic::query()->create([
        'user_id' => $user->id,
        'session_id' => 'session-test',
        'event_key' => 'product_viewed',
    ]);

    $this->actingAs($user)
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertRedirect(route('products.index'));

    $this->assertModelMissing($user);
    expect($analytic->fresh()->user_id)->toBeNull();
});

it('does not allow a regular user to enter the admin panel', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin')
        ->assertForbidden();
});
