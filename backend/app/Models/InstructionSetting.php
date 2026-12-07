<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property array<int, array{code: string, symbol: string, label: string, exchange_rate: float, countries?: array<int, string>, is_default?: bool}> $currencies
 */
class InstructionSetting extends Model
{
    protected $fillable = ['currencies'];

    protected function casts(): array
    {
        return ['currencies' => 'array'];
    }
}
