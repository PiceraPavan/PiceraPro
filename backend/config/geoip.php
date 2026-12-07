<?php

$databasePath = env('GEOIP_COUNTRY_DATABASE');
if (is_string($databasePath) && $databasePath !== '' && ! preg_match('/^(?:[A-Za-z]:[\\\\\/]|\/|\\\\\\\\)/', $databasePath)) {
    $databasePath = base_path($databasePath);
}

return [
    'country_database' => $databasePath ?: storage_path('app/geoip/GeoLite2-Country.mmdb'),
];
