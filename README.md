<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Registrar for Laravel: Sell and manage domains from Laravel, with verified registrar webhooks"></p>

# HiTechCloud Registrar for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Registrar. It registers the PHP client `hitechcloud/registrar-sdk` in the container and adds a config file, a facade, webhook middleware and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-registrar-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-registrar-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Laravel pieces around the PHP client: Check and quote; Orders; Client from the container; One config file; Webhook middleware; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Receive events"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-registrar-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-registrar-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/registrar-laravel)](https://packagist.org/packages/hitechcloud/registrar-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/registrar-sdk`](https://github.com/hitechcloudvn/hitechcloud-registrar-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/registrar-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/registrar-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-registrar-config
```

The service provider and the `HiTechCloudRegistrar` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_REGISTRAR_URL` | API base URL (default `https://epp.hitechcloud.vn/v1`) |
| `HITECHCLOUD_REGISTRAR_KEY` | API key |
| `HITECHCLOUD_REGISTRAR_WEBHOOK_SECRET` | Webhook signing secret |
| `HITECHCLOUD_REGISTRAR_WEBHOOK_TOLERANCE` | Maximum webhook age in seconds (default 300) |
| `HITECHCLOUD_REGISTRAR_TIMEOUT`, `HITECHCLOUD_REGISTRAR_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-registrar.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Registrar\RegistrarClient;
use HiTechCloud\Laravel\Registrar\Facades\Registrar;

$result = Registrar::client()->system->health();

// or inject the client
public function show(RegistrarClient $client) { return $client->system->health(); }
```

Errors are `HiTechCloud\Registrar\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `system` | 2 | Service health; Identity |
| `catalog` | 4 | TLDs on sale with VND sale prices and rules; Check availability for 1-50 domains; Live price quote for an operation and one or more term lengths; WHOIS/RDAP lookup with personal data redacted |
| `locations` | 2 | Vietnamese provinces for .vn registrant profiles; Wards of a province |
| `domains` | 5 | List domains visible to the key; Domain detail; Refresh domain data from the upstream registry/provider; Operations and audit history of a domain |
| `orders` | 4 | Register a domain; Transfer a domain in; Renew a domain; Restore a domain in redemption |
| `lifecycle` | 6 | Request domain deletion; Status of a pending transfer; Approve; Current EPP status flags split into client*/server* |
| `manage` | 11 | Get nameservers; Replace nameservers; Get domain contacts; Update contacts |
| `dns` | 10 | DNS records hosted at the provider; Replace the full DNS record set at the provider; List host objects; Create a host object with IPs |
| `contacts` | 5 | List standalone contact objects; Create a contact object; Get a contact object; Update a contact object |
| `poll` | 2 | Unacknowledged event messages; Acknowledge a poll message |

Each group is a property of the client, for example `Registrar::client()->system`. `php artisan hitechcloud:registrar:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-registrar-sdk#readme).

## Webhooks

```php
Route::post('/webhooks/registrar', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.registrar.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

Events: `domain.register`, `domain.transfer`, `domain.renew`, `domain.restore`, `domain.status_changed`, `domain.delete_requested`, `domain.delete`, `domain.nameservers`, `domain.contacts`, `domain.lock`, `domain.privacy`, `domain.dns`, `domain.dnssec`, `domain.host.upsert`, `domain.host.delete`, `domain.statuses`, `domain.transfer_approve`, `domain.transfer_reject`, `domain.transfer_cancel`, `domain.epp_code`, `domain.epp_code_send`, `domain.restore_report`, `operation.succeeded`.

## Artisan

```bash
php artisan hitechcloud:registrar:ping        # check configuration and connectivity
php artisan hitechcloud:registrar:endpoints   # list the 51 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Registrar\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
