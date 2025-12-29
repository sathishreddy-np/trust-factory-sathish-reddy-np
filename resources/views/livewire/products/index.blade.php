<?php

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $layout = 'components.layouts.app.sidebar';

    public function mount(): void
    {
        $this->authorize('viewAny', Product::class);
    }

    public function addToCart(int $productId, int $quantity = 1, CartService $cartService): void
    {
        $product = Product::findOrFail($productId);

        $this->authorize('view', $product);

        try {
            $cartService->addToCart($product, $quantity);
            
            $cartCount = Auth::user()->cartItems()->sum('quantity');
            $this->dispatch('cart-updated', count: $cartCount);
            $this->dispatch('toast', message: 'Product added to cart successfully!', type: 'success');
        } catch (\Exception $e) {
            $this->dispatch('toast', message: $e->getMessage(), type: 'error');
        }
    }

    public function updateCartQuantity(int $productId, int $quantity, CartService $cartService): void
    {
        $product = Product::findOrFail($productId);
        $this->authorize('view', $product);

        $cartItem = Auth::user()->cartItems()
            ->where('product_id', $productId)
            ->first();

        if (!$cartItem) {
            $this->dispatch('toast', message: 'Item not found in cart.', type: 'error');
            return;
        }

        try {
            $cartService->updateQuantity($cartItem, $quantity);
            
            $cartCount = Auth::user()->cartItems()->sum('quantity');
            $this->dispatch('cart-updated', count: $cartCount);
            if ($quantity > 0) {
                $this->dispatch('toast', message: 'Cart updated successfully!', type: 'success');
            }
        } catch (\Exception $e) {
            $this->dispatch('toast', message: $e->getMessage(), type: 'error');
        }
    }

    public function getCartQuantityForProduct(int $productId): int
    {
        $cartItem = Auth::user()->cartItems()
            ->where('product_id', $productId)
            ->first();

        return $cartItem ? $cartItem->quantity : 0;
    }

    public function removeProductFromCart(int $productId, CartService $cartService): void
    {
        $cartItem = Auth::user()->cartItems()
            ->where('product_id', $productId)
            ->first();

        if (!$cartItem) {
            $this->dispatch('toast', message: 'Item not found in cart.', type: 'error');
            return;
        }

        $this->authorize('delete', $cartItem);

        try {
            $cartService->removeFromCart($cartItem);
            
            $cartCount = Auth::user()->cartItems()->sum('quantity');
            $this->dispatch('cart-updated', count: $cartCount);
            $this->dispatch('toast', message: 'Product removed from cart!', type: 'success');
        } catch (\Exception $e) {
            $this->dispatch('toast', message: $e->getMessage(), type: 'error');
        }
    }

    public function with(): array
    {
        return [
            'title' => __('Products'),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
            <div>
                <h1 class="text-2xl font-bold">{{ __('Products') }}</h1>
                <p class="text-zinc-600 dark:text-zinc-400">{{ __('Browse our selection of products') }}</p>
            </div>

            <div class="grid w-full grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (Product::all() as $product)
                    @php
                        $cartQuantity = $this->getCartQuantityForProduct($product->id);
                    @endphp
                    <div class="flex flex-col rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                        <div class="flex flex-1 flex-col gap-4">
                            <div>
                                <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                                @if ($product->description)
                                    <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2">
                                        {{ $product->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-auto flex items-center justify-between">
                                <div>
                                    <p class="text-2xl font-bold">{{ number_format($product->price, 2, ',', '.') }} €</p>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                                        @if ($product->stock_quantity > 0)
                                            <span class="text-green-600 dark:text-green-400">
                                                {{ $product->stock_quantity }} in stock
                                            </span>
                                        @else
                                            <span class="text-red-600 dark:text-red-400">Out of stock</span>
                                        @endif
                                    </p>
                                    @if($cartQuantity > 0)
                                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-500">
                                            {{ $cartQuantity }} in cart
                                        </p>
                                    @endif
                                </div>
                            </div>

                            @if($product->stock_quantity === 0 && $cartQuantity > 0)
                                <div class="flex flex-col gap-2">
                                    <flux:button
                                        variant="primary"
                                        class="w-full"
                                        disabled
                                    >
                                        {{ __('Out of Stock') }}
                                    </flux:button>
                                    <flux:button
                                        wire:click="removeProductFromCart({{ $product->id }})"
                                        variant="danger"
                                        class="w-full"
                                    >
                                        {{ __('Remove from Cart') }}
                                    </flux:button>
                                </div>
                            @elseif($product->stock_quantity === 0)
                                <flux:button
                                    variant="primary"
                                    class="w-full"
                                    disabled
                                >
                                    {{ __('Out of Stock') }}
                                </flux:button>
                            @elseif($cartQuantity > 0)
                                <div class="flex items-center gap-2">
                                    <flux:button
                                        wire:click="updateCartQuantity({{ $product->id }}, {{ $cartQuantity - 1 }})"
                                        variant="ghost"
                                        size="sm"
                                        class="flex-1"
                                    >
                                        -
                                    </flux:button>
                                    <span class="w-12 text-center font-semibold">{{ $cartQuantity }}</span>
                                    <flux:button
                                        wire:click="updateCartQuantity({{ $product->id }}, {{ $cartQuantity + 1 }})"
                                        variant="ghost"
                                        size="sm"
                                        class="flex-1"
                                        :disabled="$product->stock_quantity == 0"
                                    >
                                        +
                                    </flux:button>
                                </div>
                            @else
                                <flux:button
                                    wire:click="addToCart({{ $product->id }}, 1)"
                                    variant="primary"
                                    class="w-full"
                                >
                                    {{ __('Add to Cart') }}
                                </flux:button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if (Product::count() === 0)
                <flux:callout>
                    {{ __('No products available at the moment.') }}
                </flux:callout>
            @endif
</div>
