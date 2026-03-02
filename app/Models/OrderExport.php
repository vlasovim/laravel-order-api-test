<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $order_id
 * @property int $status
 * @property string $external_url
 * @property int $attempts
 * @property string|null $response
 * @property string|null $exported_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class OrderExport extends Model
{
    protected $fillable = [
        'order_id',
        'status',
        'external_url',
        'attempts',
        'response',
        'exported_at',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
