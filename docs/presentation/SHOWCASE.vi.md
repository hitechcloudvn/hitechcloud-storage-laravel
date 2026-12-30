<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Storage cho Laravel"></p>

# Showcase: HiTechCloud Storage cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Tạo bucket, cấp khoá S3 và theo dõi dung lượng từ Laravel.

Tải về: [PowerPoint](hitechcloud-storage-laravel-vi.pptx) · [PDF](hitechcloud-storage-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| Khách mới phải chờ cấp bucket | Job tạo khách lập bucket và người dùng phụ trong một lượt |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="Bucket; Người dùng phụ; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/storage-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/storage-sdk | Client PHP với 20 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-storage.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/storage-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-storage-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:storage:ping
php artisan hitechcloud:storage:endpoints
```

## Giới hạn cần tính trước

- **Không phải client tải tệp.** Tải lên, tải xuống đi qua endpoint S3 bằng thư viện S3
- **Đổi khoá là khoá cũ hỏng.** Hãy cập nhật mọi ứng dụng ngay khi đổi secret
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-storage-laravel-vi.pdf)
