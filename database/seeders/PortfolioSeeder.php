<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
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

        if (Project::count() === 0) {
            Project::insert([
                [
                    'title' => 'NetGuard Recon & Port Scanner',
                    'category' => 'An ninh mạng',
                    'description' => 'Công cụ quét cổng mạng đa luồng và phát hiện dịch vụ cơ bản phục vụ kiểm thử nội bộ (lab), hỗ trợ xuất báo cáo JSON và cảnh báo cổng mở bất thường.',
                    'tech_stack' => json_encode(['Python', 'Socket', 'Nmap', 'Linux']),
                    'github_url' => 'https://github.com',
                    'demo_url' => null,
                    'image_path' => null,
                    'featured' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'OWASP Top 10 Security Lab',
                    'category' => 'Bảo mật',
                    'description' => 'Bộ ghi chú thực hành và môi trường lab mô phỏng các lỗ hổng web phổ biến (SQLi, XSS, CSRF, IDOR) kèm giải pháp vá lỗi chuẩn trên PHP & Laravel.',
                    'tech_stack' => json_encode(['Laravel', 'PHP', 'Burp Suite', 'SQLite']),
                    'github_url' => 'https://github.com',
                    'demo_url' => null,
                    'image_path' => null,
                    'featured' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Cyber Portfolio & Interactive Terminal',
                    'category' => 'Web Dev',
                    'description' => 'Trang portfolio cá nhân xây dựng bằng Laravel & Tailwind CSS, tích hợp terminal tương tác, liên kết bảo mật và tối ưu triển khai serverless trên Vercel.',
                    'tech_stack' => json_encode(['Laravel', 'Tailwind CSS', 'Blade', 'JavaScript']),
                    'github_url' => 'https://github.com',
                    'demo_url' => null,
                    'image_path' => null,
                    'featured' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'CTF Write-ups & Crypto Scripts',
                    'category' => 'CTF',
                    'description' => 'Kho tổng hợp lời giải các thử thách Web Exploitation, Forensics và Cryptography cùng bộ script giải mã tự động viết bằng Python.',
                    'tech_stack' => json_encode(['Python', 'Bash', 'Wireshark', 'CyberChef']),
                    'github_url' => 'https://github.com',
                    'demo_url' => null,
                    'image_path' => null,
                    'featured' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
