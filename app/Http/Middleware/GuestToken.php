<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengenali pelanggan tamu lewat cookie berisi UUID. Ambil nilainya dengan GuestToken::from($request).
 */
class GuestToken
{
    public const ATTRIBUTE = 'guest_token';

    public function handle(Request $request, Closure $next): Response
    {
        $name = config('laku.guest_cookie');
        $token = $request->cookie($name);

        if (! is_string($token) || ! Str::isUuid($token)) {
            $token = (string) Str::uuid();
        }

        $request->attributes->set(self::ATTRIBUTE, $token);

        // Masa berlaku diperpanjang setiap kunjungan.
        Cookie::queue($name, $token, config('laku.guest_cookie_days') * 24 * 60);

        return $next($request);
    }

    public static function from(Request $request): ?string
    {
        return $request->attributes->get(self::ATTRIBUTE);
    }
}
