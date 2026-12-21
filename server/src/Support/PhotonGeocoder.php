<?php

namespace Fleetbase\Photon\Support;

use Fleetbase\Photon\Http\ApiKeyClient;
use Geocoder\Provider\Photon\Photon;
use Geocoder\Provider\Provider;
use Psr\Http\Client\ClientInterface;

/**
 * Photon as a Fleet-Ops geocoding provider: what the system administrator
 * sees and fills in, and how a geocoder is built from those settings.
 */
class PhotonGeocoder
{
    public const KEY = 'photon';

    /**
     * Komoot's public server, offered for light use without a guarantee.
     */
    public const PUBLIC_SERVER = 'https://photon.komoot.io';

    public const DEFAULT_API_KEY_PARAMETER = 'api_key';

    /**
     * The languages a Photon server answers in unless it was built with others.
     */
    public const DEFAULT_LANGUAGES = 'en,de,fr';

    /**
     * The configuration for a Fleet-Ops GeocoderProviderDescriptor.
     *
     * @return array<string, mixed>
     */
    public static function descriptor(): array
    {
        return [
            'key'            => static::KEY,
            'name'           => 'Photon',
            'description'    => 'Open-source geocoder built on OpenStreetMap data, self-hosted or the public Komoot server.',
            'package'        => 'fleetbase/photon-api',
            'provider_class' => Photon::class,
            'docs_url'       => 'https://github.com/komoot/photon',
            'capabilities'   => ['forward' => true, 'reverse' => true, 'nearby' => false],
            'schema'         => [
                [
                    'key'      => 'url',
                    'label'    => 'Server URL',
                    'type'     => 'url',
                    'required' => true,
                    'default'  => static::PUBLIC_SERVER,
                    'help'     => 'The address of the Photon server, without /api.',
                ],
                [
                    'key'     => 'languages',
                    'label'   => 'Languages',
                    'type'    => 'text',
                    'default' => static::DEFAULT_LANGUAGES,
                    'help'    => 'The languages the server answers in, separated by commas. A lookup in any other language is sent without one, and the server answers in the local language.',
                ],
                [
                    'key'   => 'api_key',
                    'label' => 'API key',
                    'type'  => 'secret',
                    'help'  => 'Only for a hosted server that asks for one. Sent with every request as the query parameter below.',
                ],
                [
                    'key'     => 'api_key_parameter',
                    'label'   => 'API key parameter',
                    'type'    => 'text',
                    'default' => static::DEFAULT_API_KEY_PARAMETER,
                    'help'    => 'The query parameter the server expects the API key in.',
                ],
            ],
            'factory' => [static::class, 'make'],
        ];
    }

    /**
     * The geocoder-php provider for the saved settings.
     *
     * @param array<string, mixed> $settings
     */
    public static function make(array $settings, ClientInterface $http): Provider
    {
        $url = rtrim(trim((string) ($settings['url'] ?? '')), '/');

        // The provider adds the endpoint itself.
        $url = (string) preg_replace('#/api$#', '', $url);

        if ($url === '') {
            throw new \InvalidArgumentException('Photon needs a server URL.');
        }

        return new SupportedLanguages(new Photon(static::withApiKey($http, $settings), $url), static::languages($settings));
    }

    /**
     * The languages the server answers in.
     *
     * @param array<string, mixed> $settings
     *
     * @return string[]
     */
    public static function languages(array $settings): array
    {
        $languages = trim((string) ($settings['languages'] ?? '')) ?: static::DEFAULT_LANGUAGES;

        return array_values(array_filter(array_map('trim', explode(',', strtolower($languages)))));
    }

    /**
     * The HTTP client, sending the API key with every request when one is set.
     *
     * @param array<string, mixed> $settings
     */
    public static function withApiKey(ClientInterface $http, array $settings): ClientInterface
    {
        $apiKey    = trim((string) ($settings['api_key'] ?? ''));
        $parameter = trim((string) ($settings['api_key_parameter'] ?? '')) ?: static::DEFAULT_API_KEY_PARAMETER;

        return $apiKey !== '' ? new ApiKeyClient($http, $parameter, $apiKey) : $http;
    }
}
