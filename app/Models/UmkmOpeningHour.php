<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\UmkmOpeningHourFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['umkm_id', 'day_of_week', 'opens_at', 'closes_at', 'is_closed'])]
class UmkmOpeningHour extends Model
{
    /** @use HasFactory<UmkmOpeningHourFactory> */
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    /**
     * Jam buka inklusif, jam tutup eksklusif.
     */
    public function covers(CarbonInterface $at): bool
    {
        if ($this->is_closed || $this->opens_at === null || $this->closes_at === null) {
            return false;
        }

        $time = $at->format('H:i:s');

        return $time >= $this->opens_at && $time < $this->closes_at;
    }

    protected function opensAt(): Attribute
    {
        return Attribute::set(fn (?string $value) => self::normalizeTime($value));
    }

    protected function closesAt(): Attribute
    {
        return Attribute::set(fn (?string $value) => self::normalizeTime($value));
    }

    /**
     * "08:00" disimpan sebagai "08:00:00" supaya perbandingan string benar di SQLite.
     */
    private static function normalizeTime(?string $value): ?string
    {
        return $value !== null && strlen($value) === 5 ? $value.':00' : $value;
    }
}
