# DatVe.vn - Hệ thống đặt vé trực tuyến (Laravel MVC + AI Chatbot)

Hệ thống đặt vé sự kiện trực tuyến được xây dựng trên **Laravel 11** theo mô hình **MVC**, tích hợp **AI Chatbot** sử dụng Anthropic Claude API để hỗ trợ khách hàng đặt vé.

## Tính năng nổi bật

- **Quản lý sự kiện**: Concert, sân khấu, thể thao, workshop, festival.
- **Hệ thống đặt vé**: Chọn loại vé, số lượng, thanh toán qua VNPay/MoMo.
- **AI Chatbot**: Tích hợp Claude AI, hiểu tiếng Việt tự nhiên, hỗ trợ 24/7.
- **Tài khoản người dùng**: Đăng ký, đăng nhập, quản lý vé đã đặt.
- **Trang quản trị**: Dashboard thống kê, quản lý sự kiện và đơn đặt vé.
- **API RESTful**: Tích hợp cho mobile app.

## Công nghệ sử dụng

- **Backend**: PHP 8.2, Laravel 11, MySQL 8
- **Frontend**: Blade, Vanilla JS, CSS3
- **AI**: Anthropic Claude API (claude-sonnet-4-6)
- **Thanh toán**: VNPay, MoMo
- **Auth**: Laravel Sanctum

## Cài đặt nhanh

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Truy cập: http://localhost:8000

Tài khoản admin demo: `admin@datve.vn` / `admin123`

## Cấu trúc thư mục (MVC)

```
app/
├── Http/Controllers/      # Controller xử lý HTTP
├── Models/                # Eloquent Models
├── Services/              # Business logic
└── Http/Middleware/       # Middleware

resources/views/           # Blade templates (View)
routes/                    # Định nghĩa route
database/                  # Migrations & Seeders
public/                    # Tài nguyên tĩnh
```
