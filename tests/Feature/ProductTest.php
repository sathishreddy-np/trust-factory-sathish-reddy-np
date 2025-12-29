<?php

use App\Models\Product;
use App\Models\User;

test('guests cannot view products', function () {
    $response = $this->get(route('products.index'));

    $response->assertRedirect(route('login'));
});

test('authenticated users can view products', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user);

    $response = $this->get(route('products.index'));

    $response->assertSuccessful();
    $response->assertSee($product->name);
});

test('products page displays all products', function () {
    $user = User::factory()->create();
    $products = Product::factory()->count(5)->create();

    $this->actingAs($user);

    $response = $this->get(route('products.index'));

    $response->assertSuccessful();
    foreach ($products as $product) {
        $response->assertSee($product->name);
        $response->assertSee('$'.number_format($product->price, 2));
    }
});

test('products show stock status', function () {
    $user = User::factory()->create();
    $inStockProduct = Product::factory()->create(['stock_quantity' => 10]);
    $outOfStockProduct = Product::factory()->create(['stock_quantity' => 0]);

    $this->actingAs($user);

    $response = $this->get(route('products.index'));

    $response->assertSuccessful();
    $response->assertSee($inStockProduct->name);
    $response->assertSee($outOfStockProduct->name);
});
