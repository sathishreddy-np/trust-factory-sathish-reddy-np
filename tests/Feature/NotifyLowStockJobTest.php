<?php

use App\Jobs\NotifyLowStock;
use App\Models\Product;
use Illuminate\Support\Facades\Queue;

test('notify low stock job can be dispatched', function () {
    Queue::fake();

    $product = Product::factory()->create(['stock_quantity' => 3]);

    NotifyLowStock::dispatch($product);

    Queue::assertPushed(NotifyLowStock::class, function ($job) use ($product) {
        return $job->product->id === $product->id;
    });
});

test('notify low stock job sends email when handled', function () {
    \Illuminate\Support\Facades\Notification::fake();

    $product = Product::factory()->create([
        'name' => 'Test Product',
        'stock_quantity' => 3,
        'price' => 29.99,
    ]);

    $job = new NotifyLowStock($product);
    $job->handle();

    \Illuminate\Support\Facades\Notification::assertSentTo(
        new \Illuminate\Notifications\AnonymousNotifiable,
        \App\Notifications\LowStockNotification::class,
        function ($notification) use ($product) {
            return $notification->product->id === $product->id;
        }
    );
});
