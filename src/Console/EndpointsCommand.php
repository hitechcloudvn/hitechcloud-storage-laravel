<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Storage\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Storage endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['GET', '/service/{id}/s3', 'cephS3->s3Info()', ''],
        ['GET', '/service/{id}/s3/credentials', 'cephS3->s3Credentials()', ''],
        ['GET', '/service/{id}/s3/usage', 'cephS3->s3Usage()', ''],
        ['GET', '/service/{id}/s3/metrics', 'cephS3->s3Metrics()', ''],
        ['GET', '/service/{id}/s3/buckets', 'cephS3->s3Buckets()', ''],
        ['POST', '/service/{id}/s3/buckets', 'cephS3->s3BucketCreate()', ''],
        ['DELETE', '/service/{id}/s3/buckets/{bucket}', 'cephS3->s3BucketDelete()', 'dangerous'],
        ['GET', '/service/{id}/s3/subusers', 'cephS3->s3Subusers()', ''],
        ['POST', '/service/{id}/s3/subusers', 'cephS3->s3SubuserCreate()', ''],
        ['DELETE', '/service/{id}/s3/subusers/{subuser}', 'cephS3->s3SubuserDelete()', 'dangerous'],
        ['POST', '/service/{id}/s3/key', 'cephS3->s3RotateKey()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:storage:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Storage API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudStorage::client()->...');

        return self::SUCCESS;
    }
}
