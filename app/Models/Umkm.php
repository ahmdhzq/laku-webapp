<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\UmkmFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name', 'slug', 'category', 'description', 'address', 'latitude', 'longitude', 'phone', 'cover_path',
    'queue_prefix', 'avg_minutes_per_order', 'accepts_orders', 'is_active',
])]
class Umkm extends Model
{
    /** @use HasFactory<UmkmFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'nasi' => 'Nasi',
        'mie_bakso' => 'Mie & Bakso',
        'minuman' => 'Minuman',
        'sate' => 'Sate',
        'camilan' => 'Camilan',
        'lainnya' => 'Lainnya',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'avg_minutes_per_order' => 'integer',
            'accepts_orders' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function openingHours(): HasMany
    {
        return $this->hasMany(UmkmOpeningHour::class)->orderBy('day_of_week');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class)->orderBy('sort_order')->orderBy('id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function queueCounters(): HasMany
    {
        return $this->hasMany(QueueCounter::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where($this->qualifyColumn('is_active'), true);
    }

    public function scopeOpenNow(Builder $query, ?CarbonInterface $at = null): void
    {
        $at ??= now();
        $time = $at->format('H:i:s');

        $query->where($this->qualifyColumn('is_active'), true)
            ->where($this->qualifyColumn('accepts_orders'), true)
            ->whereHas('openingHours', fn (Builder $hours) => $hours
                ->where('day_of_week', $at->dayOfWeek)
                ->where('is_closed', false)
                ->where('opens_at', '<=', $time)
                ->where('closes_at', '>', $time));
    }

    public function hoursFor(CarbonInterface $date): ?UmkmOpeningHour
    {
        return $this->openingHours->firstWhere('day_of_week', $date->dayOfWeek);
    }

    public function isOpenNow(?CarbonInterface $at = null): bool
    {
        $at ??= now();

        return $this->is_active
            && $this->accepts_orders
            && (bool) $this->hoursFor($at)?->covers($at);
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn () => self::CATEGORIES[$this->category] ?? self::CATEGORIES['lainnya']);
    }
}
