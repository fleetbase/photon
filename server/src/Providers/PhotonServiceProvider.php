<?php

namespace Fleetbase\Photon\Providers;

use Fleetbase\FleetOps\Support\Geocoding\GeocoderProviderDescriptor;
use Fleetbase\FleetOps\Support\Geocoding\GeocoderProviderRegistry;
use Fleetbase\Photon\Support\PhotonGeocoder;
use Illuminate\Support\ServiceProvider;

/**
 * Adds Photon to the geocoders a system administrator can choose under
 * Admin -> Platform -> Maps and routing.
 */
class PhotonServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // A Fleet-Ops from before the geocoder provider registry has nothing
        // to register with; the extension then does nothing.
        if (!class_exists(GeocoderProviderRegistry::class) || !class_exists(GeocoderProviderDescriptor::class)) {
            return;
        }

        $this->callAfterResolving(GeocoderProviderRegistry::class, function (GeocoderProviderRegistry $registry) {
            $registry->register(new GeocoderProviderDescriptor(PhotonGeocoder::descriptor()));
        });
    }
}
