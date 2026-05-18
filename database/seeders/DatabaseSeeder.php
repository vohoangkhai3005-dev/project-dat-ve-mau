<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Quản trị viên',
            'email' => 'admin@datve.vn',
            'phone' => '0900000000',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Khách hàng demo
        User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'user@datve.vn',
            'phone' => '0911111111',
            'password' => Hash::make('user12345'),
            'role' => 'customer',
        ]);

        $events = [
            [
                'title' => 'Sơn Tùng M-TP - Sky Tour 2026',
                'description' => 'Đêm nhạc của ngôi sao hàng đầu Việt Nam với dàn âm thanh ánh sáng đẳng cấp quốc tế.',
                'category' => 'concert',
                'venue' => 'Sân vận động Mỹ Đình',
                'city' => 'Hà Nội',
                'address' => 'Lê Đức Thọ, Nam Từ Liêm, Hà Nội',
                'start_date' => now()->addDays(30),
                'end_date' => now()->addDays(30)->addHours(3),
                'organizer' => 'M-TP Entertainment',
                'min_price' => 800000,
                'max_price' => 5000000,
                'total_seats' => 25000,
                'available_seats' => 25000,
                'is_featured' => true,
                'image' => 'events/concert1.jpg',
            ],
            [
                'title' => 'Liveshow Hà Anh Tuấn - Saigon Feel',
                'description' => 'Đêm nhạc acoustic ấm cúng giữa lòng thành phố.',
                'category' => 'concert',
                'venue' => 'Nhà hát Hòa Bình',
                'city' => 'TP. Hồ Chí Minh',
                'address' => '240-242 Đường 3/2, Quận 10',
                'start_date' => now()->addDays(15),
                'end_date' => now()->addDays(15)->addHours(2),
                'organizer' => 'Viet Vision',
                'min_price' => 600000,
                'max_price' => 3500000,
                'total_seats' => 2400,
                'available_seats' => 2400,
                'is_featured' => true,
            ],
            [
                'title' => 'Vở kịch Hồn Trương Ba Da Hàng Thịt',
                'description' => 'Tác phẩm sân khấu kinh điển của Lưu Quang Vũ.',
                'category' => 'theater',
                'venue' => 'Nhà hát Lớn Hà Nội',
                'city' => 'Hà Nội',
                'address' => '1 Tràng Tiền, Hoàn Kiếm',
                'start_date' => now()->addDays(10),
                'end_date' => now()->addDays(10)->addHours(2),
                'organizer' => 'Nhà hát Tuổi Trẻ',
                'min_price' => 200000,
                'max_price' => 1000000,
                'total_seats' => 800,
                'available_seats' => 800,
                'is_featured' => false,
            ],
            [
                'title' => 'V-League: Hà Nội FC vs HAGL',
                'description' => 'Trận derby kinh điển vòng 12 V-League 2026.',
                'category' => 'sports',
                'venue' => 'Sân vận động Hàng Đẫy',
                'city' => 'Hà Nội',
                'address' => '9 Trịnh Hoài Đức',
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(7)->addHours(2),
                'organizer' => 'VPF',
                'min_price' => 100000,
                'max_price' => 500000,
                'total_seats' => 22000,
                'available_seats' => 22000,
                'is_featured' => true,
            ],
            [
                'title' => 'Workshop AI cho doanh nghiệp',
                'description' => 'Khóa học ứng dụng AI vào vận hành doanh nghiệp 2026.',
                'category' => 'workshop',
                'venue' => 'Trung tâm Hội nghị Quốc gia',
                'city' => 'Hà Nội',
                'address' => 'Phạm Hùng',
                'start_date' => now()->addDays(20),
                'end_date' => now()->addDays(20)->addHours(8),
                'organizer' => 'AI Academy Vietnam',
                'min_price' => 1500000,
                'max_price' => 5000000,
                'total_seats' => 300,
                'available_seats' => 300,
                'is_featured' => false,
            ],
            [
                'title' => 'Lễ hội âm nhạc Mùa Hè 2026',
                'description' => 'Lễ hội ngoài trời với 20+ nghệ sĩ trong và ngoài nước.',
                'category' => 'festival',
                'venue' => 'Công viên Yên Sở',
                'city' => 'Hà Nội',
                'address' => 'Yên Sở, Hoàng Mai',
                'start_date' => now()->addDays(45),
                'end_date' => now()->addDays(46),
                'organizer' => 'Monsoon Music',
                'min_price' => 1200000,
                'max_price' => 8000000,
                'total_seats' => 50000,
                'available_seats' => 50000,
                'is_featured' => true,
            ],
        ];

        foreach ($events as $e) {
            $event = Event::create($e);

            // Tạo các loại vé cho mỗi sự kiện
            Ticket::create([
                'event_id' => $event->id,
                'type' => 'VIP',
                'name' => 'Vé VIP',
                'description' => 'Vị trí đẹp nhất, kèm quà tặng và meet&greet',
                'price' => $event->max_price,
                'quantity' => (int) ($event->total_seats * 0.1),
                'color' => '#fbbf24',
            ]);

            Ticket::create([
                'event_id' => $event->id,
                'type' => 'Standard',
                'name' => 'Vé Standard',
                'description' => 'Vị trí trung tâm tầm nhìn tốt',
                'price' => ($event->min_price + $event->max_price) / 2,
                'quantity' => (int) ($event->total_seats * 0.4),
                'color' => '#3b82f6',
            ]);

            Ticket::create([
                'event_id' => $event->id,
                'type' => 'Economy',
                'name' => 'Vé phổ thông',
                'description' => 'Vị trí khán đài',
                'price' => $event->min_price,
                'quantity' => (int) ($event->total_seats * 0.5),
                'color' => '#10b981',
            ]);
        }
    }
}
