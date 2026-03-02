<?php

namespace Database\Seeders;

use App\Enums\ProductCategory;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Customer::factory()->count(10)->create();

        foreach (ProductCategory::cases() as $category) {
            Product::factory()
                ->count(15)
                ->create([
                    'category' => $category,
                ]);
        }
    }
}
