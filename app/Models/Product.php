<?php

namespace App\Models;

use App\Enums\ProductCategory;
use App\Models\Builders\ProductBuilder;
use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $sku
 * @property numeric $price
 * @property int $stock_quantity
 * @property ProductCategory $category
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static ProductBuilder query()
 */
#[UseEloquentBuilder(ProductBuilder::class)]
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'price',
        'stock_quantity',
        'category',
    ];

    protected $casts = [
        'category' => ProductCategory::class,
        'price'    => 'decimal:2',
    ];
}
