<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientInfo extends Model
{
    protected $fillable = [
        'lead_name',
        'spouse_name',
        'event_type',
        'capture_date',
        'package',
        'photo_path',
        'photo_link',
        'editor_note',
        'services_included',
        'complementary_services',
        'keycloak_user_id',
        'service_id',
        'order_id',
    ];

    protected $casts = [
        'capture_date' => 'date',
        'services_included' => 'array',
        'complementary_services' => 'array',   //
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
