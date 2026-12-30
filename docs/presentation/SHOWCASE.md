<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Registrar for Laravel"></p>

# HiTechCloud Registrar for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Sell and manage domains from Laravel, with verified registrar webhooks.

Download: [PowerPoint](hitechcloud-registrar-laravel-en.pptx) · [PDF](hitechcloud-registrar-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| Domain orders are typed into a reseller panel | The order job calls the API with your order number as the key |
| Each webhook route repeats the signature check | The middleware rejects a wrong signature before your code runs |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="Check and quote; Orders; Client from the container; One config file; Webhook middleware; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Receive events">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/registrar-laravel | This package: provider, facade, config file and commands |
| hitechcloud/registrar-sdk | PHP client with 51 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-registrar.php | Published configuration, every value can come from .env |
| hitechcloud.registrar.webhook | Route middleware that verifies webhook signatures |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/registrar-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-registrar-config

# .env
HITECHCLOUD_REGISTRAR_KEY=...
HITECHCLOUD_REGISTRAR_WEBHOOK_SECRET=...

php artisan hitechcloud:registrar:ping
php artisan hitechcloud:registrar:endpoints
```

## Before you deploy

- **Orders are charged.** Register, transfer, renew and restore use your reseller balance
- **.vn needs a dossier.** Registrant documents are required by VNNIC rules before the name is active
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-registrar-laravel-en.pdf)
