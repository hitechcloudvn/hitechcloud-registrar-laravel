<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Registrar\Http;

use HiTechCloud\Laravel\Core\ConfigRepository;
use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;
use HiTechCloud\Registrar\Webhook;

/**
 * Verifies HiTechCloud Registrar webhook signatures (alias `hitechcloud.registrar.webhook`).
 * The decoded event is available as $request->attributes->get('hitechcloud_webhook').
 */
final class VerifyWebhookSignature extends WebhookMiddleware
{
    protected function secret(): ?string
    {
        return ConfigRepository::string((array) config('hitechcloud-registrar'), 'webhook_secret');
    }

    protected function verify(string $payload, array $headers, string $secret): mixed
    {
        $tolerance = config('hitechcloud-registrar.webhook_tolerance');

        return Webhook::verify($payload, self::flattenHeaders($headers), $secret, $tolerance === null ? null : (int) $tolerance);
    }
}
