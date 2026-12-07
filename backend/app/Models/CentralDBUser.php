<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property string|null $provider
 * @property string|null $provider_id
 * @property string|null $username
 * @property string $status
 * @property string|null $registered_from
 */
class CentralDBUser extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $connection = 'central';

    protected $table = 'users';

    protected $fillable = [
        'name',
        'name',
        'email',
        'password',
        'provider',
        'provider_id',
        'username',
        'email_verified_at',
        'registered_from',
        'avatar',
        'role_id',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
