<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedServices\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\ManagedServices\ManagedServicesClient.
 *
 * @property-read \HiTechCloud\ManagedServices\Resources\ServicesResource $services
 * @property-read \HiTechCloud\ManagedServices\Resources\ServiceStatusResource $serviceStatus
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\ManagedServices\ManagedServicesClient
 */
final class ManagedServices extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-managed-services';
    }

    /** The underlying client, for resource access: ManagedServices::client()->services->... */
    public static function client(): \HiTechCloud\ManagedServices\ManagedServicesClient
    {
        /** @var \HiTechCloud\ManagedServices\ManagedServicesClient */
        return static::getFacadeRoot();
    }
}
