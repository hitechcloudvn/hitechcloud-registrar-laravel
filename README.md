# HiTechCloud Registrar for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Registrar PHP SDK](https://github.com/hitechcloudvn/hitechcloud-registrar-sdk) (`hitechcloud/registrar-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-registrar-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-registrar-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\Registrar\RegistrarClient;
use HiTechCloud\Laravel\Registrar\Facades\Registrar;

$result = Registrar::client()->system->health();

// or inject the client
public function show(RegistrarClient $client) { return $client->system->health(); }
```

Errors are `HiTechCloud\Registrar\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Webhooks

```php
Route::post('/webhooks/registrar', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.registrar.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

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
