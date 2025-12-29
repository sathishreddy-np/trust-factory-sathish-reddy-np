<?php

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Livewire\Volt\Volt;

test('guests cannot view cart', function () {
    $response = $this->get(route('cart.index'));

    $response->assertRedirect(route('login'));
});

test('authenticated users can view their cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    CartItem::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($user);

    $response = $this->get(route('cart.index'));

    $response->assertSuccessful();
    $response->assertSee($product->name);
});

test('users can add product to cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $this->actingAs($user);

    Volt::test('products.index')
        ->call('addToCart', $product->id);

    expect($user->cartItems)->toHaveCount(1);
    expect($user->cartItems->first()->product_id)->toBe($product->id);
    expect($user->cartItems->first()->quantity)->toBe(1);
});

test('adding same product twice increments quantity', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $cartService->addToCart($product);
    $cartService->addToCart($product);

    expect($user->cartItems)->toHaveCount(1);
    expect($user->cartItems->first()->quantity)->toBe(2);
});

test('users can update cart item quantity', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $cartItem = CartItem::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->actingAs($user);

    Volt::test('cart.index')
        ->call('updateQuantity', $cartItem, 5);

    $cartItem->refresh();
    expect($cartItem->quantity)->toBe(5);
});

test('users can remove item from cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $cartItem = CartItem::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($user);

    Volt::test('cart.index')
        ->call('removeFromCart', $cartItem);

    expect($user->cartItems()->count())->toBe(0);
});

test('users can clear their cart', function () {
    $user = User::factory()->create();
    $products = Product::factory()->count(3)->create();

    foreach ($products as $product) {
        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    $this->actingAs($user);

    Volt::test('cart.index')
        ->call('clearCart');

    expect($user->cartItems()->count())->toBe(0);
});

test('users cannot modify other users cart items', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $product = Product::factory()->create();
    $cartItem = CartItem::factory()->create([
        'user_id' => $user2->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($user1);

    Volt::test('cart.index')
        ->call('updateQuantity', $cartItem, 5)
        ->assertForbidden();
});
