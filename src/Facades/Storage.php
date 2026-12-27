<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Storage\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Storage\StorageClient.
 *
 * @property-read \HiTechCloud\Storage\Resources\ServicesResource $services
 * @property-read \HiTechCloud\Storage\Resources\CephS3Resource $cephS3
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Storage\StorageClient
 */
final class Storage extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-storage';
    }

    /** The underlying client, for resource access: Storage::client()->services->... */
    public static function client(): \HiTechCloud\Storage\StorageClient
    {
        /** @var \HiTechCloud\Storage\StorageClient */
        return static::getFacadeRoot();
    }
}
