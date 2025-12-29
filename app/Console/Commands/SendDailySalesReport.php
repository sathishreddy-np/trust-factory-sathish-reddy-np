<?php

namespace App\Console\Commands;

use App\Mail\DailySalesReport;
use App\Models\CartItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-daily-sales-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily sales report to admin';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = now()->startOfDay();
        $yesterday = $today->copy()->subDay();

        // Calculate sales metrics for yesterday (since we run at 23:00, we report on the day that just ended)
        $cartItems = CartItem::whereDate('created_at', $yesterday)
            ->orWhereDate('updated_at', $yesterday)
            ->with('product')
            ->get();

        $totalItems = $cartItems->sum('quantity');
        $totalRevenue = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
        $uniqueProducts = $cartItems->unique('product_id')->count();
        $uniqueCustomers = $cartItems->unique('user_id')->count();

        $salesData = [
            'date' => $yesterday->format('Y-m-d'),
            'total_items' => $totalItems,
            'total_revenue' => $totalRevenue,
            'unique_products' => $uniqueProducts,
            'unique_customers' => $uniqueCustomers,
            'average_order_value' => $uniqueCustomers > 0 ? $totalRevenue / $uniqueCustomers : 0,
        ];

        $adminEmail = config('mail.admin_address', 'admin@example.com');

        Mail::to($adminEmail)->send(new DailySalesReport($salesData));

        $this->info('Daily sales report sent to '.$adminEmail);

        return Command::SUCCESS;
    }
}
