<?php

namespace App\Services;

use App\Jobs\NotifyLowStock;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartService
{
    /**
     * Add a product to the cart or update quantity if already exists.
     */
    public function addToCart(Product $product, int $quantity = 1): CartItem
    {
        return DB::transaction(function () use ($product, $quantity) {
            // Refresh product to get latest stock
            $product->refresh();

            $cartItem = CartItem::firstOrNew(
                [
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                ]
            );

            $oldQuantity = $cartItem->exists ? $cartItem->quantity : 0;
            $newQuantity = $oldQuantity + $quantity;

            // Check if product is in stock
            if ($product->stock_quantity <= 0) {
                throw new \Exception('Product is out of stock.');
            }

            // Check if requested quantity exceeds available stock
            if ($newQuantity > $product->stock_quantity) {
                throw new \Exception("Only {$product->stock_quantity} items available in stock.");
            }

            if ($cartItem->exists) {
                $cartItem->increment('quantity', $quantity);
            } else {
                $cartItem->quantity = $quantity;
                $cartItem->save();
            }

            // Refresh to get updated quantity
            $cartItem->refresh();

            // Decrease product stock
            $product->decrement('stock_quantity', $quantity);
            $product->refresh();

            // Dispatch low stock notification if stock is below threshold
            if ($product->stock_quantity < 5) {
                NotifyLowStock::dispatch($product);
            }

            return $cartItem;
        });
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(CartItem $cartItem): bool
    {
        $this->authorize($cartItem);

        // Load product relationship if not already loaded
        if (! $cartItem->relationLoaded('product')) {
            $cartItem->load('product');
        }

        // Restore stock quantity
        $cartItem->product->increment('stock_quantity', $cartItem->quantity);

        return $cartItem->delete();
    }

    /**
     * Update the quantity of a cart item.
     */
    public function updateQuantity(CartItem $cartItem, int $quantity): bool
    {
        $this->authorize($cartItem);

        if ($quantity <= 0) {
            return $this->removeFromCart($cartItem);
        }

        // Load product relationship if not already loaded
        if (! $cartItem->relationLoaded('product')) {
            $cartItem->load('product');
        }

        // Load product relationship if not already loaded
        if (! $cartItem->relationLoaded('product')) {
            $cartItem->load('product');
        }

        // Refresh product to get latest stock
        $cartItem->product->refresh();

        $oldQuantity = $cartItem->quantity;
        $quantityDifference = $quantity - $oldQuantity;

        // Check if product is in stock
        if ($cartItem->product->stock_quantity <= 0 && $quantityDifference > 0) {
            throw new \Exception('Product is out of stock.');
        }

        // Check if requested quantity exceeds available stock (considering current cart quantity)
        $availableStock = $cartItem->product->stock_quantity + $oldQuantity;
        if ($quantity > $availableStock) {
            throw new \Exception("Only {$availableStock} items available in stock.");
        }

        // Update cart quantity
        $cartItem->quantity = $quantity;
        $cartItem->save();

        // Adjust product stock
        if ($quantityDifference > 0) {
            // Increasing quantity - decrease stock
            $cartItem->product->decrement('stock_quantity', $quantityDifference);
            $cartItem->product->refresh();

            // Dispatch low stock notification if stock is below threshold
            if ($cartItem->product->stock_quantity < 5) {
                NotifyLowStock::dispatch($cartItem->product);
            }
        } elseif ($quantityDifference < 0) {
            // Decreasing quantity - increase stock
            $cartItem->product->increment('stock_quantity', abs($quantityDifference));
        }

        return true;
    }

    /**
     * Get all cart items for a user with eager loading.
     */
    public function getCartItems(User $user)
    {
        return $user->cartItems()->with('product')->get();
    }

    /**
     * Clear all items from the user's cart.
     */
    public function clearCart(User $user): int
    {
        $cartItems = $user->cartItems()->with('product')->get();

        // Restore stock for all items
        foreach ($cartItems as $cartItem) {
            $cartItem->product->increment('stock_quantity', $cartItem->quantity);
        }

        return $user->cartItems()->delete();
    }

    /**
     * Get the cart quantity for a specific product.
     */
    public function getCartQuantityForProduct(User $user, int $productId): int
    {
        $cartItem = $user->cartItems()
            ->where('product_id', $productId)
            ->first();

        return $cartItem ? $cartItem->quantity : 0;
    }

    /**
     * Authorize that the user owns the cart item.
     */
    protected function authorize(CartItem $cartItem): void
    {
        if (Auth::id() !== $cartItem->user_id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
