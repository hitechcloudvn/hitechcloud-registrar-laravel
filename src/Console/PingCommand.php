<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Registrar\Console;

use Illuminate\Console\Command;
use HiTechCloud\Registrar\RegistrarClient;
use HiTechCloud\Registrar\Exception\ApiError;

/** Checks connectivity and credentials by calling health (GET /health). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:registrar:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Registrar';

    public function handle(RegistrarClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->system->health();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /health');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
