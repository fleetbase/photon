<?php

namespace Fleetbase\Photon\Tests\Support;

use GuzzleHttp\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * An HTTP client that answers every request with one canned response and
 * keeps the requests it was sent.
 */
class FakeClient implements ClientInterface
{
    /** @var RequestInterface[] */
    public array $requests = [];

    public function __construct(protected string $body = '[]', protected int $status = 200)
    {
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;

        return new Response($this->status, ['Content-Type' => 'application/json'], $this->body);
    }

    public function lastRequest(): RequestInterface
    {
        return $this->requests[array_key_last($this->requests)];
    }

    /**
     * @return array<string, string>
     */
    public function lastQuery(): array
    {
        parse_str($this->lastRequest()->getUri()->getQuery(), $query);

        return $query;
    }
}
