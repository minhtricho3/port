<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::firstOrCreate(
            ['email' => 'triclone1234@gmail.com'],
            [
                'display_name' => 'Tri Dang',
                'full_name' => 'Đặng Minh Trí',
                'birthday' => '16/12/20xx',
                'headline' => 'Developer • Bảo mật & An ninh mạng',
                'bio' => 'Xin chào! Mình là Đặng Minh Trí (Tri Dang) — một người đam mê lập trình, bảo mật hệ thống và an ninh mạng. Mình yêu thích việc xây dựng ứng dụng web tối ưu, phân tích lỗ hổng bảo mật, thử thách bản thân qua các bài lab CTF và nghiên cứu cách bảo vệ hạ tầng mạng an toàn hơn.',
                'status_text' => 'Online • Đang nghiên cứu Code & An ninh mạng',
                'location' => 'Việt Nam',
                'hobbies' => [
                    'Code & Backend',
                    'Bảo mật ứng dụng',
                    'An ninh mạng',
                    'CTF & Pentesting',
                    'Linux & Homelab',
                    'Reverse & Recon',
                ],
                'facebook_url' => 'https://facebook.com/vhlosa',
                'facebook_handle' => 'facebook.com/vhlosa',
                'discord_handle' => 'osa_vhl',
                'email' => 'triclone1234@gmail.com',
                'avatar_path' => null,
            ]
        );
    }
}
