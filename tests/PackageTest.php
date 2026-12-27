<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Storage\Tests;

use HiTechCloud\Laravel\Storage\Console\EndpointsCommand;
use HiTechCloud\Laravel\Storage\Facades\Storage;
use HiTechCloud\Storage\StorageClient;
use HiTechCloud\Storage\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(StorageClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-storage'));
        self::assertSame($client, Storage::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Storage::client()->services->service();
        self::assertSame('/v1/service', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Storage::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(20, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:storage:endpoints')
            ->expectsOutputToContain('/service')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:storage:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:storage:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/storage-laravel')->assertExitCode(0);
    }
}
