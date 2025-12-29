<?php

use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Volt\Component;

new class extends Component {
    public string $layout = 'components.layouts.app.sidebar';

    public function mount(): void
    {
        $this->authorize('viewAny', CartItem::class);
    }

    public function getCartItemsProperty()
    {
        $cartService = app(CartService::class);

        return $cartService->getCartItems(Auth::user());
    }

    public function getTotalProperty()
    {
        return $this->cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
    }

    public function updateQuantity(CartItem $cartItem, int $quantity, CartService $cartService): void
    {
        $this->authorize('update', $cartItem);

        try {
            $cartService->updateQuantity($cartItem, $quantity);
            
            $cartCount = Auth::user()->cartItems()->sum('quantity');
            $this->dispatch('cart-updated', count: $cartCount);
            $this->dispatch('toast', message: 'Cart updated successfully!', type: 'success');
        } catch (\Exception $e) {
            $this->dispatch('toast', message: $e->getMessage(), type: 'error');
        }
    }

    public function removeFromCart(CartItem $cartItem, CartService $cartService): void
    {
        $this->authorize('delete', $cartItem);

        $cartService->removeFromCart($cartItem);
        
        $cartCount = Auth::user()->cartItems()->sum('quantity');
        $this->dispatch('cart-updated', count: $cartCount);
        $this->dispatch('toast', message: 'Item removed from cart!', type: 'success');
    }

    public function clearCart(CartService $cartService): void
    {
        $cartService->clearCart(Auth::user());
        
        $this->dispatch('cart-updated', count: 0);
        $this->dispatch('toast', message: 'Cart cleared!', type: 'success');
    }

    public function with(): array
    {
        return [
            'title' => __('Shopping Cart'),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
            <div>
                <h1 class="text-2xl font-bold">{{ __('Shopping Cart') }}</h1>
                <p class="text-zinc-600 dark:text-zinc-400">{{ __('Review and manage your cart items') }}</p>
            </div>

            @if ($this->cartItems->isEmpty())
                <flux:callout>
                    {{ __('Your cart is empty.') }}
                    <flux:link :href="route('products.index')" wire:navigate class="mt-2">
                        {{ __('Browse Products') }}
                    </flux:link>
                </flux:callout>
            @else
                <div class="flex flex-col gap-6 lg:flex-row">
                    <div class="flex-1">
                        <div class="flex flex-col gap-4">
                            @foreach ($this->cartItems as $item)
                                <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex-1">
                                            <h3 class="text-lg font-semibold">{{ $item->product->name }}</h3>
                                            @if ($item->product->description)
                                                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                                                    {{ Str::limit($item->product->description, 100) }}
                                                </p>
                                            @endif
                                            <p class="mt-2 text-lg font-bold">{{ number_format($item->product->price, 2, ',', '.') }} €</p>
                                        </div>

                                        <div class="flex flex-col items-end gap-2">
                                            <div class="flex items-center gap-2">
                                                <flux:button
                                                    wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                                    variant="ghost"
                                                    size="sm"
                                                    :disabled="$item->quantity <= 1"
                                                >
                                                    -
                                                </flux:button>

                                                <span class="w-12 text-center font-semibold">{{ $item->quantity }}</span>

                                                <flux:button
                                                    wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                                    variant="ghost"
                                                    size="sm"
                                                    :disabled="$item->quantity >= $item->product->stock_quantity"
                                                >
                                                    +
                                                </flux:button>
                                            </div>

                                            <p class="text-sm font-semibold">
                                                Subtotal: {{ number_format($item->quantity * $item->product->price, 2, ',', '.') }} €
                                            </p>

                                            <flux:button
                                                wire:click="removeFromCart({{ $item->id }})"
                                                variant="danger"
                                                size="sm"
                                            >
                                                {{ __('Remove') }}
                                            </flux:button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            <flux:button
                                wire:click="clearCart"
                                variant="danger"
                            >
                                {{ __('Clear Cart') }}
                            </flux:button>
                        </div>
                    </div>

                    <div class="lg:w-80">
                        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                            <h2 class="mb-4 text-xl font-bold">{{ __('Order Summary') }}</h2>

                            <div class="flex flex-col gap-2">
                                <div class="flex justify-between">
                                    <span class="text-zinc-600 dark:text-zinc-400">{{ __('Items') }}:</span>
                                    <span class="font-semibold">{{ $this->cartItems->sum('quantity') }}</span>
                                </div>

                                <div class="mt-4 flex justify-between border-t border-zinc-200 dark:border-zinc-700 pt-4">
                                    <span class="text-lg font-bold">{{ __('Total') }}:</span>
                                    <span class="text-lg font-bold">{{ number_format($this->total, 2, ',', '.') }} €</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
</div>
