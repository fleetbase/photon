<?php

/*
|--------------------------------------------------------------------------
| Test bootstrap
|--------------------------------------------------------------------------
|
| The extension only needs a container and the two Fleet-Ops registry
| classes. When Fleet-Ops is not installed beside it, stand-ins with the
| same shape are loaded so the wiring can still be tested.
|
*/

require __DIR__ . '/../../vendor/autoload.php';

if (!class_exists(Fleetbase\FleetOps\Support\Geocoding\GeocoderProviderRegistry::class)) {
    require __DIR__ . '/../stubs/fleetops.php';
}

require __DIR__ . '/helpers.php';
