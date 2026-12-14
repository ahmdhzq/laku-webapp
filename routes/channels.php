<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

/*
 * Kanal broadcast (arsitektur bagian 7). Fase 1: BROADCAST_CONNECTION=log dan klien memakai polling.
 *
 * `order.{ulid}` kanal publik untuk pelanggan (ULID tidak bisa ditebak), jadi tidak perlu otorisasi.
 */

// private-umkm.{umkmId}.orders: kasir dan dapur warung tersebut.
Broadcast::channel('umkm.{umkmId}.orders', fn (User $user, int $umkmId) => $user->umkm_id === $umkmId);
