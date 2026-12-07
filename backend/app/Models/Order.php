<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $order_number
 * @property string|null $client_user_id
 * @property string|null $client_name
 * @property string|null $client_email
 * @property int|null $service_id
 * @property string|null $service_name
 * @property string $currency
 * @property string $subtotal
 * @property string|null $rush_service
 * @property string|null $coupon_code
 * @property string $total_amount
 * @property array<string, mixed> $details
 * @property string $status
 */
class Order extends Model
{
    protected $fillable = [
        'order_number',
        'client_user_id',
        'client_name',
        'client_email',
        'service_id',
        'service_name',
        'currency',
        'subtotal',
        'rush_service',
        'coupon_code',
        'total_amount',
        'details',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'details' => 'array',
        ];
    }

    public function clientInfo(): HasOne
    {
        return $this->hasOne(ClientInfo::class);
    }
}
