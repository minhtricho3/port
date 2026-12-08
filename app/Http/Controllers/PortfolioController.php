<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Database\Seeders\PortfolioSeeder;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $profile = Profile::first();

        if (! $profile) {
            (new PortfolioSeeder)->run();
            $profile = Profile::firstOrFail();
        }

        $projects = [
            [
                'code' => '01',
                'title' => 'SunnyCloud',
                'category' => 'Game Hosting & VPS',
                'status' => 'Đang phát triển lại',
                'status_type' => 'rebuilding',
                'description' => 'Cung cấp dịch vụ hosting Minecraft hiệu năng cao và VPS giá rẻ, tối ưu độ trễ thấp cùng hệ thống quản lý dễ sử dụng.',
                'tags' => ['Minecraft Hosting', 'VPS Giá Rẻ', 'Anti-DDoS', 'Pterodactyl'],
                'url' => null,
                'button_label' => 'Đang phát triển lại',
            ],
            [
                'code' => '02',
                'title' => 'STACloud',
                'category' => 'Personal & Business Hosting',
                'status' => 'Đang hoạt động',
                'status_type' => 'live',
                'description' => 'Cung cấp dịch vụ hosting ổn định, bảo mật cao dành cho cá nhân và doanh nghiệp với hạ tầng tốc độ cao và hỗ trợ tận tâm.',
                'tags' => ['Web Hosting', 'Cá nhân & Doanh nghiệp', 'SSL Miễn phí', 'High Uptime'],
                'url' => 'https://stacloud.eu.cc',
                'button_label' => 'Truy cập STACloud',
            ],
        ];

        $skills = [
            [
                'group' => 'Lập trình & Phát triển Web',
                'icon' => 'code',
                'accent' => 'emerald',
                'items' => [
                    ['name' => 'PHP & Laravel', 'level' => 88, 'tag' => 'Backend'],
                    ['name' => 'Python Scripting', 'level' => 84, 'tag' => 'Automation / Sec'],
                    ['name' => 'HTML / CSS / Tailwind', 'level' => 86, 'tag' => 'Frontend'],
                    ['name' => 'JavaScript (ES6+)', 'level' => 80, 'tag' => 'Interactive UI'],
                    ['name' => 'SQL / SQLite / MySQL', 'level' => 82, 'tag' => 'Database'],
                ],
            ],
            [
                'group' => 'Bảo mật & An ninh mạng',
                'icon' => 'shield',
                'accent' => 'cyan',
                'items' => [
                    ['name' => 'Web Security (OWASP Top 10)', 'level' => 85, 'tag' => 'AppSec'],
                    ['name' => 'Network Security & TCP/IP', 'level' => 82, 'tag' => 'NetSec'],
                    ['name' => 'Linux / Kali Linux / Bash', 'level' => 84, 'tag' => 'OS & CLI'],
                    ['name' => 'Burp Suite / Wireshark / Nmap', 'level' => 80, 'tag' => 'Pentest Tools'],
                    ['name' => 'CTF (Web, Forensics, Crypto)', 'level' => 78, 'tag' => 'CTF Player'],
                ],
            ],
        ];

        $focusAreas = [
            [
                'code' => '01',
                'title' => 'Secure Coding & Web Architecture',
                'description' => 'Xây dựng ứng dụng web sạch, chống lại XSS, SQL Injection, CSRF và kiểm soát phân quyền chặt chẽ ngay từ tầng mã nguồn.',
                'tags' => ['Laravel', 'Clean Code', 'OWASP'],
            ],
            [
                'code' => '02',
                'title' => 'An ninh mạng & Phân tích lưu lượng',
                'description' => 'Tìm hiểu giao thức mạng, cấu hình tường lửa, giám sát gói tin bằng Wireshark và đánh giá bề mặt tấn công trên hệ thống lab.',
                'tags' => ['TCP/IP', 'Wireshark', 'Nmap'],
            ],
            [
                'code' => '03',
                'title' => 'CTF & Tự động hóa kiểm thử',
                'description' => 'Giải bài tập Capture The Flag và viết script Python/Bash giúp tự động hóa các tác vụ trinh sát và kiểm tra bảo mật.',
                'tags' => ['Python', 'CTF', 'Automation'],
            ],
        ];

        return view('portfolio.index', compact(
            'profile',
            'projects',
            'skills',
            'focusAreas'
        ));
    }
}
