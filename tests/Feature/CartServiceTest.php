<?php

use App\Jobs\NotifyLowStock;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Facades\Queue;

test('cart service can add product to cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $cartItem = $cartService->addToCart($product);

    expect($cartItem)->toBeInstanceOf(CartItem::class);
    expect($cartItem->user_id)->toBe($user->id);
    expect($cartItem->product_id)->toBe($product->id);
    expect($cartItem->quantity)->toBe(1);
});

test('cart service increments quantity when adding same product', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $cartService->addToCart($product);
    $cartItem = $cartService->addToCart($product, 2);

    expect($cartItem->quantity)->toBe(3);
});

test('cart service dispatches low stock job when stock is low', function () {
    Queue::fake();

    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 3]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $cartService->addToCart($product);

    Queue::assertPushed(NotifyLowStock::class, function ($job) use ($product) {
        return $job->product->id === $product->id;
    });
});

test('cart service does not dispatch low stock job when stock is sufficient', function () {
    Queue::fake();

    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $cartService->addToCart($product);

    Queue::assertNotPushed(NotifyLowStock::class);
});

test('cart service can remove item from cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $cartItem = CartItem::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $result = $cartService->removeFromCart($cartItem);

    expect($result)->toBeTrue();
    expect(CartItem::find($cartItem->id))->toBeNull();
});

test('cart service can update quantity', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $cartItem = CartItem::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $result = $cartService->updateQuantity($cartItem, 5);

    expect($result)->toBeTrue();
    $cartItem->refresh();
    expect($cartItem->quantity)->toBe(5);
});

test('cart service removes item when quantity is zero', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $cartItem = CartItem::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->actingAs($user);

    $cartService = app(CartService::class);
    $cartService->updateQuantity($cartItem, 0);

    expect(CartItem::find($cartItem->id))->toBeNull();
});

test('cart service gets cart items with eager loading', function () {
    $user = User::factory()->create();
    $products = Product::factory()->count(3)->create();

    foreach ($products as $product) {
        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    $cartService = app(CartService::class);
    $cartItems = $cartService->getCartItems($user);

    expect($cartItems)->toHaveCount(3);
    foreach ($cartItems as $cartItem) {
        expect($cartItem->relationLoaded('product'))->toBeTrue();
    }
});

test('cart service can clear cart', function () {
    $user = User::factory()->create();
    $products = Product::factory()->count(3)->create();

    foreach ($products as $product) {
        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    $cartService = app(CartService::class);
    $deletedCount = $cartService->clearCart($user);

    expect($deletedCount)->toBe(3);
    expect($user->cartItems()->count())->toBe(0);
});

test('cart service prevents unauthorized cart modifications', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $product = Product::factory()->create();
    $cartItem = CartItem::factory()->create([
        'user_id' => $user2->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($user1);

    $cartService = app(CartService::class);

    expect(fn () => $cartService->removeFromCart($cartItem))->toThrow(\Symfony\Component\HttpKernel\Exception\HttpException::class);
});
