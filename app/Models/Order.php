<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Builders\OrderBuilder;
use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property int $id
 * @property int $customer_id
 * @property OrderStatus $status
 * @property numeric $total_amount
 * @property string|null $confirmed_at
 * @property string|null $shipped_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Customer $customer
 * @property-read Collection<int, OrderItem> $items
 * @method static OrderBuilder query()
 */
#[UseEloquentBuilder(OrderBuilder::class)]
class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'status',
        'total_amount',
        'confirmed_at',
        'shipped_at',
    ];

    protected $casts = [
        'status'       => OrderStatus::class,
        'total_amount' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'shipped_at'   => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
