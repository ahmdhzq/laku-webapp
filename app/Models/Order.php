<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Carbon\CarbonInterface;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Kolom `status` hanya boleh diubah oleh kelas di app/Actions/Orders.
 */
#[Fillable([
    'umkm_id', 'guest_token', 'customer_name', 'business_date', 'payment_code', 'status', 'queue_number', 'total',
    'note', 'placed_at', 'confirmed_at', 'ready_at', 'completed_at', 'cancelled_at', 'cancel_reason', 'cancelled_by',
    'confirmed_by',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory, HasUlids;

    /**
     * Kunci utama tetap `id`; ULID hanya untuk URL publik.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['ulid'];
    }

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'business_date' => 'date',
            'queue_number' => 'integer',
            'total' => 'integer',
            'placed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'ready_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->orderBy('created_at')->orderBy('id');
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function scopeForUmkm(Builder $query, ?int $umkmId): void
    {
        $query->where($this->qualifyColumn('umkm_id'), $umkmId);
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereIn($this->qualifyColumn('status'), OrderStatus::active());
    }

    /**
     * Nomor antrean tampil, mis. "A-012". Null sebelum dikonfirmasi.
     */
    protected function queueCode(): Attribute
    {
        return Attribute::get(fn () => $this->queue_number === null
            ? null
            : sprintf('%s-%03d', $this->umkm->queue_prefix, $this->queue_number));
    }

    /**
     * Menunggu konfirmasi sudah lebih dari separuh batas kedaluwarsa (layar 04b).
     */
    protected function confirmOverdue(): Attribute
    {
        return Attribute::get(fn () => $this->status === OrderStatus::AwaitingConfirmation
            && $this->confirmOverdueAt()->isPast());
    }

    public function confirmOverdueAt(): CarbonInterface
    {
        return $this->placed_at->copy()->addMinutes(intdiv((int) config('laku.pending_expiry_minutes'), 2));
    }
}
