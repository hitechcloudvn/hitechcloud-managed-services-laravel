<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedServices\Console;

use Illuminate\Console\Command;
use HiTechCloud\ManagedServices\ManagedServicesClient;
use HiTechCloud\ManagedServices\Exception\ApiError;

/** Checks connectivity and credentials by calling service (GET /service). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:managed-services:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Managed Services';

    public function handle(ManagedServicesClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->services->service();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /service');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
