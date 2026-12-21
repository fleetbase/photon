<?php

namespace Fleetbase\Photon\Http;

use GuzzleHttp\Psr7\Uri;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * An HTTP client that adds the API key to every request as a query parameter,
 * for hosted servers that ask for one. The geocoder-php provider has no
 * setting for it.
 */
class ApiKeyClient implements ClientInterface
{
    public function __construct(protected ClientInterface $client, protected string $parameter, protected string $apiKey)
    {
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        return $this->client->sendRequest($request->withUri(Uri::withQueryValue($request->getUri(), $this->parameter, $this->apiKey)));
    }
}
