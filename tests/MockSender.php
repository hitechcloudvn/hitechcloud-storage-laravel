<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Storage\Tests;

use HiTechCloud\Storage\HttpResponse;
use HiTechCloud\Storage\HttpSender;

/** Fake HTTP: answers every request with a fixed JSON body and records it. No network. */
final class MockSender implements HttpSender
{
    /** @var list<array{method: string, url: string, headers: array<string, string>, body: ?string}> */
    public array $calls = [];

    public function __construct(private readonly int $status = 200, private readonly string $body = '{"ok":true}')
    {
    }

    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): HttpResponse
    {
        $this->calls[] = ['method' => $method, 'url' => $url, 'headers' => $headers, 'body' => $body];

        return new HttpResponse($this->status, ['Content-Type' => 'application/json'], $this->body);
    }
}
