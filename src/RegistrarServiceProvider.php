<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Registrar;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Registrar\RegistrarClient;
use HiTechCloud\Registrar\HttpSender;

/** Registers the HiTechCloud Registrar client, facade alias, commands and webhook middleware. */
final class RegistrarServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-registrar';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-registrar.php';
    }

    protected function clientClass(): string
    {
        return RegistrarClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/registrar-laravel';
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

        return new RegistrarClient($options);
    }

    public function boot(): void
    {
        parent::boot();
        $this->app->make('router')->aliasMiddleware('hitechcloud.registrar.webhook', Http\VerifyWebhookSignature::class);
    }
}
