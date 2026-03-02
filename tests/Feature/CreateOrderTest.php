<?php

namespace Tests\Feature;

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_order_creation(): void
    {
        $customer = Customer::factory()->create();

        $product1 = Product::factory()->create([
            'price'          => 100,
            'stock_quantity' => 10,
        ]);

        $product2 = Product::factory()->create([
            'price'          => 50,
            'stock_quantity' => 20,
        ]);

        $payload = [
            'customer_id' => $customer->id,
            'items'       => [
                [
                    'product_id' => $product1->id,
                    'quantity'   => 2,
                ],
                [
                    'product_id' => $product2->id,
                    'quantity'   => 3,
                ],
            ],
        ];

        $response = $this->postJson('/api/v1/orders', $payload);

        $response->assertCreated();

        $this->assertDatabaseHas('orders', [
            'customer_id'  => $customer->id,
            'total_amount' => 350,
        ]);

        $this->assertCount(2, $response->json('data.items'));
        $this->assertDatabaseHas('products', [
            'id'             => $product1->id,
            'stock_quantity' => 8,
        ]);

        $this->assertDatabaseHas('products', [
            'id'             => $product2->id,
            'stock_quantity' => 17,
        ]);
    }
}
