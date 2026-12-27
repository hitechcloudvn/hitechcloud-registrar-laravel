<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Registrar\Tests;

use HiTechCloud\Laravel\Registrar\Console\EndpointsCommand;
use HiTechCloud\Laravel\Registrar\Facades\Registrar;
use HiTechCloud\Registrar\RegistrarClient;
use HiTechCloud\Registrar\Exception\NotFoundError;
use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(RegistrarClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-registrar'));
        self::assertSame($client, Registrar::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Registrar::client()->system->health();
        self::assertSame('/v1/health', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Registrar::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(51, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:registrar:endpoints')
            ->expectsOutputToContain('/health')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:registrar:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:registrar:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/registrar-laravel')->assertExitCode(0);
    }

    /** @return array<string, string> server variables carrying the signed headers */
    private static function signedServer(): array
    {
        return [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_REGISTRAR_SIGNATURE' => 'sha256=8f2c852a755818ab27fe07344539bc3caa56f10330082c41d7c9dc5d2ec092bb',
            'HTTP_X_REGISTRAR_TIMESTAMP' => '1700000000',
        ];
    }

    private function webhookRoute(): void
    {
        Route::post('/webhooks/registrar', static fn (Request $request) => response()->json([
            'event' => $request->attributes->get(WebhookMiddleware::ATTRIBUTE),
        ]))->middleware('hitechcloud.registrar.webhook');
    }

    public function testWebhookMiddlewareAcceptsSignedDelivery(): void
    {
        $this->webhookRoute();
        $body = '{"event":"test.event","data":{"id":1}}';
        $this->call('POST', '/webhooks/registrar', [], [], [], self::signedServer(), $body)
            ->assertOk()
            ->assertJson(['event' => json_decode($body, true)]);
    }

    public function testWebhookMiddlewareRejectsTamperedDelivery(): void
    {
        $this->webhookRoute();
        $body = str_replace('1', '2', '{"event":"test.event","data":{"id":1}}');
        $this->call('POST', '/webhooks/registrar', [], [], [], self::signedServer(), $body)
            ->assertStatus(401)
            ->assertJson(['ok' => false, 'error' => 'invalid_signature']);
    }
}
