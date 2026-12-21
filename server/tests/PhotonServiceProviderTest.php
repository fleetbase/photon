<?php

use Fleetbase\FleetOps\Support\Geocoding\GeocoderProviderRegistry;
use Fleetbase\Photon\Providers\PhotonServiceProvider;
use Fleetbase\Photon\Support\SupportedLanguages;
use Illuminate\Container\Container;

function photonApp(): Container
{
    $app = new Container();
    $app->singleton(GeocoderProviderRegistry::class, fn () => new GeocoderProviderRegistry());

    return $app;
}

test('Photon is registered when the geocoder registry is resolved', function () {
    $app = photonApp();
    (new PhotonServiceProvider($app))->register();

    $descriptor = $app->make(GeocoderProviderRegistry::class)->findByKey('photon');

    expect($descriptor)->not->toBeNull()
        ->and($descriptor->key)->toBe('photon');
});

test('Photon is registered when the registry was resolved first', function () {
    $app      = photonApp();
    $registry = $app->make(GeocoderProviderRegistry::class);

    (new PhotonServiceProvider($app))->register();

    expect($registry->findByKey('photon'))->not->toBeNull();
});

test('the registered provider builds a Photon geocoder from saved settings', function () {
    $app = photonApp();
    (new PhotonServiceProvider($app))->register();

    $provider = $app->make(GeocoderProviderRegistry::class)->findByKey('photon')->make(
        ['url' => 'https://photon.example.test'],
        fakeClient()
    );

    expect($provider)->toBeInstanceOf(SupportedLanguages::class);
});
