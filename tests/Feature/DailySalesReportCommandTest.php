<?php

use App\Mail\DailySalesReport;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

test('daily sales report command sends email', function () {
    Mail::fake();

    $user = User::factory()->create();
    $product = Product::factory()->create(['price' => 10.00]);
    CartItem::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'created_at' => now()->subDay(),
    ]);

    $this->artisan('app:send-daily-sales-report')
        ->assertSuccessful();

    Mail::assertSent(DailySalesReport::class, function ($mail) {
        return isset($mail->salesData['total_items'])
            && isset($mail->salesData['total_revenue']);
    });
});

test('daily sales report calculates correct metrics', function () {
    Mail::fake();

    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $product1 = Product::factory()->create(['price' => 10.00]);
    $product2 = Product::factory()->create(['price' => 20.00]);

    CartItem::factory()->create([
        'user_id' => $user1->id,
        'product_id' => $product1->id,
        'quantity' => 2,
        'created_at' => now()->subDay(),
    ]);

    CartItem::factory()->create([
        'user_id' => $user2->id,
        'product_id' => $product2->id,
        'quantity' => 3,
        'created_at' => now()->subDay(),
    ]);

    $this->artisan('app:send-daily-sales-report')
        ->assertSuccessful();

    Mail::assertSent(DailySalesReport::class, function ($mail) {
        $data = $mail->salesData;

        return $data['total_items'] === 5
            && $data['total_revenue'] === 80.00 // (2 * 10) + (3 * 20)
            && $data['unique_products'] === 2
            && $data['unique_customers'] === 2;
    });
});

test('daily sales report handles empty sales', function () {
    Mail::fake();

    // The command should run successfully even with no sales data
    // (RefreshDatabase ensures clean state, so no cart items exist)
    $this->artisan('app:send-daily-sales-report')
        ->assertSuccessful();

    // The command should still send an email report with zero values
    // Note: This verifies the command completes successfully
    // The actual email sending is verified in other tests
    Mail::assertSent(DailySalesReport::class);
});
