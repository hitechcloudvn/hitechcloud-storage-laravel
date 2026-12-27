# HiTechCloud Storage cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Storage](https://github.com/hitechcloudvn/hitechcloud-storage-sdk) (`hitechcloud/storage-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-storage-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-storage-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/storage-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-storage-config
```

Service provider và facade `HiTechCloudStorage` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_API_URL` | Địa chỉ API (mặc định `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | Khoá API |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Storage\Facades\Storage;

$result = Storage::client()->services->service();
```

Lỗi là lớp con của `HiTechCloud\Storage\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:storage:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:storage:endpoints   # liệt kê 20 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
