<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedServices;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\ManagedServices\ManagedServicesClient;
use HiTechCloud\ManagedServices\HttpSender;

/** Registers the HiTechCloud Managed Services client, facade alias, commands. */
final class ManagedServicesServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-managed-services';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-managed-services.php';
    }

    protected function clientClass(): string
    {
        return ManagedServicesClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/managed-services-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new ManagedServicesClient($options);
    }
}
