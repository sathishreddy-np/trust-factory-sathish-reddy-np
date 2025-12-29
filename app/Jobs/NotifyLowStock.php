<?php

namespace App\Jobs;

use App\Models\Product;
use App\Notifications\LowStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Notifications\AnonymousNotifiable;

class NotifyLowStock implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Product $product
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Send notification to admin email
        $adminEmail = config('mail.admin_address');

        (new AnonymousNotifiable)
            ->route('mail', $adminEmail)
            ->notify(new LowStockNotification($this->product));
    }
}
