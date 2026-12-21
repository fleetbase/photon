<?php

use Fleetbase\Photon\Http\ApiKeyClient;
use Fleetbase\Photon\Support\PhotonGeocoder;
use Fleetbase\Photon\Support\SupportedLanguages;
use Geocoder\Model\Bounds;
use Geocoder\Provider\Photon\Photon;
use Geocoder\Query\GeocodeQuery;
use Geocoder\Query\ReverseQuery;

$settings = fn (array $overrides = []) => array_merge(['url' => 'https://photon.example.test'], $overrides);

test('the descriptor describes Photon to Fleet-Ops', function () {
    $descriptor = PhotonGeocoder::descriptor();

    expect($descriptor['key'])->toBe('photon')
        ->and($descriptor['name'])->toBe('Photon')
        ->and($descriptor['package'])->toBe('fleetbase/photon-api')
        ->and($descriptor['provider_class'])->toBe(Photon::class)
        ->and($descriptor['capabilities'])->toBe(['forward' => true, 'reverse' => true, 'nearby' => false])
        ->and(is_callable($descriptor['factory']))->toBeTrue();
});

test('the settings form asks for a server, its languages and an optional API key', function () {
    $schema = collect(PhotonGeocoder::descriptor()['schema'])->keyBy('key');

    expect($schema->keys()->all())->toBe(['url', 'languages', 'api_key', 'api_key_parameter'])
        ->and($schema['url']['type'])->toBe('url')
        ->and($schema['url']['required'])->toBeTrue()
        ->and($schema['url']['default'])->toBe('https://photon.komoot.io')
        ->and($schema['languages']['default'])->toBe('en,de,fr')
        ->and($schema['api_key']['type'])->toBe('secret')
        ->and($schema['api_key']['required'] ?? false)->toBeFalse()
        ->and($schema['api_key_parameter']['default'])->toBe('api_key');
});

test('an address is looked up on the configured server', function () use ($settings) {
    $http     = fakeClient(fixture('search.json'));
    $provider = PhotonGeocoder::make($settings(['url' => 'https://photon.example.test/']), $http);

    $address = $provider->geocodeQuery(GeocodeQuery::create('Pariser Platz 1, Berlin')->withLocale('de'))->first();
    $request = $http->lastRequest();

    expect($provider)->toBeInstanceOf(SupportedLanguages::class)
        ->and($provider->getName())->toBe('photon')
        ->and($request->getUri()->getHost())->toBe('photon.example.test')
        ->and($request->getUri()->getPath())->toBe('/api')
        ->and($http->lastQuery()['q'])->toBe('Pariser Platz 1, Berlin')
        ->and($http->lastQuery()['lang'])->toBe('de')
        ->and($address->getStreetName())->toBe('Pariser Platz')
        ->and($address->getStreetNumber())->toBe('1')
        ->and($address->getLocality())->toBe('Berlin')
        ->and($address->getPostalCode())->toBe('10117')
        ->and($address->getCountry()->getCode())->toBe('DE')
        ->and($address->getCoordinates()->getLatitude())->toBe(52.5161583)
        ->and($address->getCoordinates()->getLongitude())->toBe(13.3789592);
});

test('coordinates are looked up on the configured server', function () use ($settings) {
    $http     = fakeClient(fixture('reverse.json'));
    $provider = PhotonGeocoder::make($settings(), $http);

    $address = $provider->reverseQuery(ReverseQuery::fromCoordinates(48.8588897, 2.320041)->withLocale('fr'))->first();

    expect($http->lastRequest()->getUri()->getPath())->toBe('/reverse')
        ->and($http->lastQuery()['lat'])->toBe('48.8588897')
        ->and($http->lastQuery()['lon'])->toBe('2.320041')
        ->and($http->lastQuery()['lang'])->toBe('fr')
        ->and($address->getStreetName())->toBe('Rue de Bourgogne')
        ->and($address->getLocality())->toBe('Paris')
        ->and($address->getCountry()->getCode())->toBe('FR');
});

test('a server URL that already ends in the endpoint is not doubled', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PhotonGeocoder::make($settings(['url' => 'https://photon.example.test/api/']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect($http->lastRequest()->getUri()->getPath())->toBe('/api');
});

test('a language the server does not have is left off an address lookup', function () use ($settings) {
    $http  = fakeClient(fixture('search.json'));
    $query = GeocodeQuery::create('Berlin')
        ->withLocale('es')
        ->withLimit(3)
        ->withBounds(new Bounds(52.3, 13.0, 52.7, 13.8))
        ->withData('lat', 52.5)
        ->withData('lon', 13.4);

    $results = PhotonGeocoder::make($settings(), $http)->geocodeQuery($query);

    expect($results->count())->toBe(1)
        ->and($http->lastQuery())->not->toHaveKey('lang')
        ->and($http->lastQuery()['q'])->toBe('Berlin')
        ->and($http->lastQuery()['limit'])->toBe('3')
        ->and($http->lastQuery()['lat'])->toBe('52.5')
        ->and($http->lastQuery()['lon'])->toBe('13.4')
        ->and($http->lastQuery())->toHaveKey('bbox');
});

test('a language the server does not have is left off a coordinate lookup', function () use ($settings) {
    $http  = fakeClient(fixture('reverse.json'));
    $query = ReverseQuery::fromCoordinates(48.8588897, 2.320041)->withLocale('es')->withLimit(2)->withData('radius', 5);

    PhotonGeocoder::make($settings(), $http)->reverseQuery($query);

    expect($http->lastQuery())->not->toHaveKey('lang')
        ->and($http->lastQuery()['limit'])->toBe('2')
        ->and($http->lastQuery()['radius'])->toBe('5')
        ->and($http->lastQuery()['lat'])->toBe('48.8588897');
});

test('a regional language is sent as its base language', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PhotonGeocoder::make($settings(), $http)->geocodeQuery(GeocodeQuery::create('Berlin')->withLocale('en-US'));
    $forward = $http->lastQuery()['lang'];

    PhotonGeocoder::make($settings(), $http)->reverseQuery(ReverseQuery::fromCoordinates(48.85, 2.32)->withLocale('fr_CA'));

    expect($forward)->toBe('en')
        ->and($http->lastQuery()['lang'])->toBe('fr');
});

test('a lookup without a language goes out as it is', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PhotonGeocoder::make($settings(), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect($http->lastQuery())->not->toHaveKey('lang');
});

test('the languages setting says which languages the server has', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PhotonGeocoder::make($settings(['languages' => ' EN, es ,, it ']), $http)->geocodeQuery(GeocodeQuery::create('Madrid')->withLocale('es'));

    expect(PhotonGeocoder::languages(['languages' => ' EN, es ,, it ']))->toBe(['en', 'es', 'it'])
        ->and(PhotonGeocoder::languages([]))->toBe(['en', 'de', 'fr'])
        ->and(PhotonGeocoder::languages(['languages' => '  ']))->toBe(['en', 'de', 'fr'])
        ->and($http->lastQuery()['lang'])->toBe('es');
});

test('no API key is sent when none is set', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PhotonGeocoder::make($settings(['api_key' => '  ']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect(PhotonGeocoder::withApiKey($http, $settings()))->toBe($http)
        ->and($http->lastQuery())->not->toHaveKey('api_key');
});

test('the API key is sent as the default query parameter', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PhotonGeocoder::make($settings(['api_key' => 'secret-key', 'api_key_parameter' => '']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect(PhotonGeocoder::withApiKey($http, $settings(['api_key' => 'secret-key'])))->toBeInstanceOf(ApiKeyClient::class)
        ->and($http->lastQuery()['api_key'])->toBe('secret-key')
        ->and($http->lastQuery()['q'])->toBe('Berlin');
});

test('the API key is sent as the configured query parameter', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PhotonGeocoder::make($settings(['api_key' => 'secret-key', 'api_key_parameter' => 'key']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect($http->lastQuery()['key'])->toBe('secret-key')
        ->and($http->lastQuery())->not->toHaveKey('api_key');
});

test('a server URL is required', function () use ($settings) {
    PhotonGeocoder::make($settings(['url' => ' ']), fakeClient());
})->throws(InvalidArgumentException::class, 'Photon needs a server URL.');

test('an address the server does not know resolves to no results', function () use ($settings) {
    $results = PhotonGeocoder::make($settings(), fakeClient('{"type":"FeatureCollection","features":[]}'))->geocodeQuery(GeocodeQuery::create('nowhere at all'));

    expect($results->isEmpty())->toBeTrue();
});
