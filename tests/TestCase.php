<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Registrar\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Registrar\Facades\Registrar;
use HiTechCloud\Laravel\Registrar\RegistrarServiceProvider;
use HiTechCloud\Registrar\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\Registrar\RegistrarClient::class);
        Registrar::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, RegistrarServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudRegistrar' => Registrar::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-registrar.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-registrar.key', 'test_key');
        $app['config']->set('hitechcloud-registrar.webhook_secret', 'whsec_test');
        // The signing vector uses a fixed timestamp, so the age check is disabled in tests.
        $app['config']->set('hitechcloud-registrar.webhook_tolerance', 0);
    }
}
