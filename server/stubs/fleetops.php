<?php

/*
|--------------------------------------------------------------------------
| Fleet-Ops stand-ins
|--------------------------------------------------------------------------
|
| The two Fleet-Ops classes this extension talks to, reduced to what it
| uses. Static analysis reads this file, and the tests load it when Fleet-Ops
| itself is not installed. It is never loaded in a Fleetbase installation.
|
*/

namespace Fleetbase\FleetOps\Support\Geocoding;

use Geocoder\Provider\Provider;
use Psr\Http\Client\ClientInterface;

class GeocoderProviderDescriptor
{
    public string $key;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(public array $config)
    {
        $this->key = (string) $config['key'];
    }

    /**
     * @param array<string, mixed> $settings
     */
    public function make(array $settings, ClientInterface $http): Provider
    {
        return ($this->config['factory'])($settings, $http);
    }
}

class GeocoderProviderRegistry
{
    /** @var array<string, GeocoderProviderDescriptor> */
    public array $providers = [];

    public function register(GeocoderProviderDescriptor $descriptor): void
    {
        $this->providers[$descriptor->key] = $descriptor;
    }

    public function findByKey(string $key): ?GeocoderProviderDescriptor
    {
        return $this->providers[$key] ?? null;
    }
}
