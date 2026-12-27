# HiTechCloud Registrar cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Registrar](https://github.com/hitechcloudvn/hitechcloud-registrar-sdk) (`hitechcloud/registrar-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudRegistrar` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_REGISTRAR_URL` | Địa chỉ API (mặc định `https://epp.hitechcloud.vn/v1`) |
| `HITECHCLOUD_REGISTRAR_KEY` | Khoá API |
| `HITECHCLOUD_REGISTRAR_WEBHOOK_SECRET` | Secret ký webhook |
| `HITECHCLOUD_REGISTRAR_WEBHOOK_TOLERANCE` | Độ trễ tối đa của webhook, giây (mặc định 300) |
| `HITECHCLOUD_REGISTRAR_TIMEOUT`, `HITECHCLOUD_REGISTRAR_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Registrar\Facades\Registrar;

$result = Registrar::client()->system->health();
```

Lỗi là lớp con của `HiTechCloud\Registrar\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Webhook

Gắn middleware `hitechcloud.registrar.webhook` vào route nhận webhook (bỏ route khỏi CSRF). Sự kiện đã xác minh nằm ở `$request->attributes->get('hitechcloud_webhook')`; chữ ký sai trả `401 {"ok":false,"error":"invalid_signature"}`.

## Lệnh Artisan

```bash
php artisan hitechcloud:registrar:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:registrar:endpoints   # liệt kê 51 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
