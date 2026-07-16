<?php

namespace App\Services;

use App\Models\Geocache;

class GeocacheLocationService
{
    /**
     * @param Geocache $geocache
     * @param float $latitude
     * @param float $longitude
     * @return bool
     *
     * Compare if the geocaches coords are withing the radius of the guests lat and long
     */
    public function isWithinRadius(
        Geocache $geocache,
        float $latitude,
        float $longitude
    ): bool {
        $distance = $this->calculateDistance($geocache->latitude, $geocache->longitude, $latitude, $longitude);
        return $distance <= $geocache->radius_meters;
    }

    /**
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @return float
     *
     * Calculate the distance in meters between two points using the haversine formula
     */
    private function calculateDistance(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $earthRadius = 6371000; // in meters

        $latDiff = deg2rad($lat2 - $lat1);
        $lonDiff = deg2rad($lon2 - $lon1);

        $a = sin($latDiff / 2) ** 2 +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($lonDiff / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
