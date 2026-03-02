<?php

namespace App\Services;

use App\DTO\CreateOrderDTO;
use App\DTO\UpdateOrderStatusDTO;
use App\Enums\CacheTag;
use App\Enums\OrderStatus;
use App\Events\OrderChanged;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidTransitionException;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function createOrder(CreateOrderDTO $dto): Order
    {
        $order = DB::transaction(function () use ($dto) {
            $order = Order::create([
                'customer_id'  => $dto->customerId,
                'status'       => OrderStatus::New,
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($dto->items as $item) {
                $product = Product::find($item->productId);

                $updated = Product::where('id', $product->id)
                    ->where('stock_quantity', '>=', $item->quantity)
                    ->decrement('stock_quantity', $item->quantity);

                if (!$updated) {
                    throw new InsufficientStockException($product, $item->quantity);
                }

                $totalPrice = $product->price * $item->quantity;

                $order->items()->create([
                    'product_id'  => $product->id,
                    'quantity'    => $item->quantity,
                    'unit_price'  => $product->price,
                    'total_price' => $totalPrice,
                ]);

                $totalAmount += $totalPrice;
            }

            $order->update(['total_amount' => $totalAmount]);

            return $order->load(['customer', 'items.product']);
        });

        Cache::tags([CacheTag::Products->value])->flush();

        return $order;
    }

    public function updateStatus(Order $order, UpdateOrderStatusDTO $dto): Order
    {
        if (!$order->status->canTransitionTo($dto->status)) {
            throw new InvalidTransitionException($order->status, $dto->status);
        }

        $timestamps = [];

        if ($field = $dto->status->timestampField()) {
            $timestamps[$field] = now();
        }

        $order->update(['status' => $dto->status, ...$timestamps]);

        event(new OrderChanged($order));

        return $order->fresh(['customer', 'items.product']);
    }
}
