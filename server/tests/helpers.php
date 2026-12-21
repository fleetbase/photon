<?php

use Fleetbase\Photon\Tests\Support\FakeClient;

/**
 * The contents of a recorded server response.
 */
function fixture(string $name): string
{
    return (string) file_get_contents(__DIR__ . '/fixtures/' . $name);
}

function fakeClient(string $body = '[]', int $status = 200): FakeClient
{
    return new FakeClient($body, $status);
}
