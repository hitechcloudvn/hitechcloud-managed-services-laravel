<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Managed Services cho Laravel"></p>

# Showcase: HiTechCloud Managed Services cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Danh sách dịch vụ, gia hạn và trạng thái ngay trong trang quản trị Laravel.

Tải về: [PowerPoint](hitechcloud-managed-services-laravel-vi.pptx) · [PDF](hitechcloud-managed-services-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Ngày gia hạn phải nhập tay vào trang quản trị | Job theo lịch đồng bộ dịch vụ và ngày đến hạn |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:managed-services:ping kiểm tra cấu hình và kết nối |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Lọc theo sản phẩm; Gia hạn và đổi chu kỳ; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/managed-services-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/managed-services-sdk | Client PHP với 11 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-managed-services.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/managed-services-laravel:^0.1
php artisan vendor:publish \
  --tag=hitechcloud-managed-services-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:managed-services:ping
php artisan hitechcloud:managed-services:endpoints
```

## Trước khi triển khai

- **Không vận hành bên trong dịch vụ.** Mở rộng cluster hay chạy truy vấn không thuộc API này
- **Gia hạn và huỷ là thật.** Hãy thử trên OTE trước: trên môi trường thật sẽ tạo hoá đơn hoặc yêu cầu huỷ
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-managed-services-laravel-vi.pdf)
