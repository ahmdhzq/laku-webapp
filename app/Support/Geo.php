<?php

namespace App\Support;

class Geo
{
    private const EARTH_RADIUS_METERS = 6_371_000;

    /**
     * Jarak garis lurus antara dua titik (haversine).
     */
    public static function distanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * self::EARTH_RADIUS_METERS * asin(min(1.0, sqrt($a)));
    }

    /**
     * "300 m" (dibulatkan per 10 m) atau "1,2 km".
     */
    public static function formatDistance(float $meters): string
    {
        $rounded = (int) (round($meters / 10) * 10);

        return $rounded < 1000
            ? $rounded.' m'
            : number_format($meters / 1000, 1, ',', '.').' km';
    }
}
