<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Registrar cho Laravel"></p>

# Showcase: HiTechCloud Registrar cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Bán và quản lý tên miền từ Laravel, webhook được kiểm chữ ký.

Tải về: [PowerPoint](hitechcloud-registrar-laravel-vi.pptx) · [PDF](hitechcloud-registrar-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Đơn tên miền phải nhập tay vào trang đại lý | Job xử lý đơn gọi API, lấy mã đơn của bạn làm khoá chống trùng |
| Route webhook nào cũng phải tự kiểm chữ ký | Middleware chặn chữ ký sai trước khi code của bạn chạy |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Kiểm tra và báo giá; Đơn hàng; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/registrar-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/registrar-sdk | Client PHP với 51 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-registrar.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| hitechcloud.registrar.webhook | Middleware cho route, kiểm chữ ký webhook |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/registrar-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-registrar-config

# .env
HITECHCLOUD_REGISTRAR_KEY=...
HITECHCLOUD_REGISTRAR_WEBHOOK_SECRET=...

php artisan hitechcloud:registrar:ping
php artisan hitechcloud:registrar:endpoints
```

## Trước khi triển khai

- **Đơn hàng bị trừ tiền.** Đăng ký, chuyển, gia hạn, khôi phục trừ vào số dư đại lý
- **.vn cần hồ sơ.** Phải có hồ sơ chủ thể theo quy định VNNIC trước khi tên miền hoạt động
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-registrar-laravel-vi.pdf)
