<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Storage\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Storage\Facades\Storage;
use HiTechCloud\Laravel\Storage\StorageServiceProvider;
use HiTechCloud\Storage\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Storage\StorageClient::class);
        Storage::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, StorageServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudStorage' => Storage::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-storage.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-storage.key', 'test_key');
    }
}
