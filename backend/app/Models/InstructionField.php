<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $field_key
 * @property string $label
 * @property string $scope
 * @property string $type
 * @property string|null $description
 * @property array<int, array<string, mixed>>|null $options
 * @property bool $is_required
 * @property bool $is_active
 * @property int $sort_order
 */
class InstructionField extends Model
{
    protected $fillable = [
        'field_key',
        'label',
        'scope',
        'type',
        'description',
        'options',
        'is_required',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
