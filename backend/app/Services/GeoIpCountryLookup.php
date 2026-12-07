<?php

namespace App\Services;

use GeoIp2\Database\Reader;
use GeoIp2\Exception\AddressNotFoundException;
use Illuminate\Support\Facades\Log;

class GeoIpCountryLookup
{
    private ?Reader $reader = null;

    public function countryCode(?string $ipAddress): ?string
    {
        if (! filter_var($ipAddress, FILTER_VALIDATE_IP)) {
            return null;
        }

        $databasePath = config('geoip.country_database');
        if (! is_string($databasePath) || ! is_file($databasePath)) {
            Log::warning('GeoIP country database is missing; using the default order currency.', [
                'database_path' => $databasePath,
            ]);

            return null;
        }

        if (! class_exists(Reader::class)) {
            Log::error('GeoIP reader package is unavailable; using the default order currency.');

            return null;
        }

        $this->reader ??= new Reader($databasePath);

        try {
            return $this->reader->country($ipAddress)->country->isoCode;
        } catch (AddressNotFoundException) {
            return null;
        }
    }
}
