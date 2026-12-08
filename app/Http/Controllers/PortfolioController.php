<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $projects = Project::latest()->get();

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

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'display_name' => ['required', 'string', 'max:80'],
            'birthday' => ['required', 'string', 'max:40'],
            'headline' => ['required', 'string', 'max:140'],
            'status_text' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:80'],
            'bio' => ['required', 'string', 'max:1000'],
            'hobbies_text' => ['required', 'string', 'max:500'],
        ]);

        $hobbies = collect(explode(',', $validated['hobbies_text']))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();

        $profile = Profile::firstOrFail();
        $profile->update([
            'full_name' => $validated['full_name'],
            'display_name' => $validated['display_name'],
            'birthday' => $validated['birthday'],
            'headline' => $validated['headline'],
            'status_text' => $validated['status_text'],
            'location' => $validated['location'] ?: 'Việt Nam',
            'bio' => $validated['bio'],
            'hobbies' => $hobbies,
        ]);

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Đã cập nhật thông tin hồ sơ!');
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:600'],
            'tech_stack_text' => ['required', 'string', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'demo_url' => ['nullable', 'url', 'max:255'],
        ], [
            'title.required' => 'Vui lòng nhập tên dự án.',
            'description.required' => 'Vui lòng nhập mô tả ngắn cho dự án.',
            'tech_stack_text.required' => 'Vui lòng nhập công nghệ sử dụng (cách nhau bởi dấu phẩy).',
            'github_url.url' => 'Link GitHub phải là URL hợp lệ (ví dụ: https://github.com/...).',
            'demo_url.url' => 'Link Demo phải là URL hợp lệ.',
        ]);

        $techStack = collect(explode(',', $validated['tech_stack_text']))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();

        Project::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'tech_stack' => $techStack,
            'github_url' => $validated['github_url'] ?? null,
            'demo_url' => $validated['demo_url'] ?? null,
            'image_path' => null,
            'featured' => true,
        ]);

        return redirect()
            ->to(route('portfolio.index').'#projects')
            ->with('success', 'Đã thêm dự án mới vào danh mục!');
    }

    public function destroyProject(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()
            ->to(route('portfolio.index').'#projects')
            ->with('success', 'Đã xóa dự án thành công.');
    }
}
