<?php

namespace App\Enums;

enum OrderStatus: string
{
    case AwaitingConfirmation = 'menunggu_konfirmasi';
    case Cooking = 'dimasak';
    case ReadyForPickup = 'siap_diambil';
    case Completed = 'selesai';
    case Cancelled = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::AwaitingConfirmation => 'Menunggu konfirmasi',
            self::Cooking => 'Dimasak',
            self::ReadyForPickup => 'Siap diambil',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /**
     * @return list<self>
     */
    public function allowedNext(): array
    {
        return match ($this) {
            self::AwaitingConfirmation => [self::Cooking, self::Cancelled],
            self::Cooking => [self::ReadyForPickup, self::Cancelled],
            self::ReadyForPickup => [self::Completed],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedNext(), true);
    }

    /**
     * Status yang masih berjalan (belum selesai atau dibatalkan).
     *
     * @return list<self>
     */
    public static function active(): array
    {
        return [self::AwaitingConfirmation, self::Cooking, self::ReadyForPickup];
    }

    /**
     * @return list<self>
     */
    public static function finished(): array
    {
        return [self::Completed, self::Cancelled];
    }
}
