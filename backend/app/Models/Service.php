<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int|null $parent_id
 * @property string $title
 * @property string|null $image
 * @property array<int, string>|null $features
 * @property array<int, string>|null $complementary_services
 * @property string|null $description
 * @property string|null $link
 * @property int $sort_order
 * @property bool $is_active
 */
class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'title',
        'slug',
        'image',
        'features',
        'complementary_services',
        'description',
        'link',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'complementary_services' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('uploads/services/'.$this->image))) {
            return asset('uploads/services/'.$this->image);
        }

        return asset('assets/services/default.jpg');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }
}
