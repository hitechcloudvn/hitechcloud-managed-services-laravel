<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedServices\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\ManagedServices\Facades\ManagedServices;
use HiTechCloud\Laravel\ManagedServices\ManagedServicesServiceProvider;
use HiTechCloud\ManagedServices\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\ManagedServices\ManagedServicesClient::class);
        ManagedServices::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, ManagedServicesServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudManagedServices' => ManagedServices::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-managed-services.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-managed-services.key', 'test_key');
    }
}
