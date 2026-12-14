<?php

namespace App\Models;

use Database\Factories\MenuFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'umkm_id', 'name', 'description', 'price', 'category', 'photo_path', 'is_available', 'is_best_seller', 'sort_order',
])]
class Menu extends Model
{
    /** @use HasFactory<MenuFactory> */
    use HasFactory, SoftDeletes;

    public const CATEGORIES = [
        'makanan' => 'Makanan',
        'minuman' => 'Minuman',
        'camilan' => 'Camilan',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_available' => 'boolean',
            'is_best_seller' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public function scopeForUmkm(Builder $query, ?int $umkmId): void
    {
        $query->where($this->qualifyColumn('umkm_id'), $umkmId);
    }
}
