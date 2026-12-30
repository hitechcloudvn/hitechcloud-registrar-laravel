<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Registrar cho Laravel: Bán và quản lý tên miền từ Laravel, webhook được kiểm chữ ký"></p>

# HiTechCloud Registrar cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Registrar. Gói đăng ký client PHP `hitechcloud/registrar-sdk` vào container, kèm tệp cấu hình, facade, middleware webhook và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-registrar-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-registrar-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Phần Laravel quanh client PHP: Kiểm tra và báo giá; Đơn hàng; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-registrar-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-registrar-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/registrar-laravel)](https://packagist.org/packages/hitechcloud/registrar-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/registrar-sdk`](https://github.com/hitechcloudvn/hitechcloud-registrar-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/registrar-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-registrar.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Registrar\RegistrarClient;
use HiTechCloud\Laravel\Registrar\Facades\Registrar;

$result = Registrar::client()->system->health();

// hoặc inject client
public function show(RegistrarClient $client) { return $client->system->health(); }
```

Lỗi là lớp con của `HiTechCloud\Registrar\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `system` | 2 | Kiểm tra tình trạng dịch vụ; Danh tính |
| `catalog` | 4 | Danh sách TLD đang bán kèm giá bán VND theo số năm và quy tắc; Kiểm tra còn trống 1–50 tên miền; Báo giá trực tuyến cho một thao tác và các số năm; Tra WHOIS/RDAP |
| `locations` | 2 | Danh sách tỉnh/thành cho hồ sơ chủ thể .vn; Danh sách phường/xã của một tỉnh |
| `domains` | 5 | Danh sách tên miền khoá được xem; Chi tiết tên miền; Đồng bộ lại dữ liệu tên miền từ nhà cung cấp/registry; Lịch sử thao tác và nhật ký của tên miền |
| `orders` | 4 | Đăng ký tên miền; Chuyển tên miền về; Gia hạn tên miền; Chuộc tên miền đang redemption |
| `lifecycle` | 6 | Yêu cầu xoá tên miền; Trạng thái yêu cầu chuyển; Chấp thuận/từ chối/huỷ chuyển; Cờ trạng thái EPP hiện tại |
| `manage` | 11 | Xem nameserver; Thay nameserver; Xem contact của tên miền; Cập nhật contact |
| `dns` | 10 | Bản ghi DNS lưu tại nhà cung cấp; Thay toàn bộ bản ghi DNS tại nhà cung cấp; Danh sách host; Tạo host kèm IP |
| `contacts` | 5 | Danh sách đối tượng contact độc lập; Tạo contact; Xem contact; Cập nhật contact |
| `poll` | 2 | Tin sự kiện chưa ack; Xác nhận đã đọc tin poll |

Mỗi nhóm là một thuộc tính của client, ví dụ `Registrar::client()->system`. `php artisan hitechcloud:registrar:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-registrar-sdk/blob/main/README.vi.md).

## Webhook

```php
Route::post('/webhooks/registrar', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.registrar.webhook');
```

Bỏ route này khỏi kiểm tra CSRF. Chữ ký sai trả `401 {"ok":false,"error":"invalid_signature"}` và code của bạn không chạy.

Sự kiện: `domain.register`, `domain.transfer`, `domain.renew`, `domain.restore`, `domain.status_changed`, `domain.delete_requested`, `domain.delete`, `domain.nameservers`, `domain.contacts`, `domain.lock`, `domain.privacy`, `domain.dns`, `domain.dnssec`, `domain.host.upsert`, `domain.host.delete`, `domain.statuses`, `domain.transfer_approve`, `domain.transfer_reject`, `domain.transfer_cancel`, `domain.epp_code`, `domain.epp_code_send`, `domain.restore_report`, `operation.succeeded`.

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Registrar\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
