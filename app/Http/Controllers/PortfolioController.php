<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Photo;
use App\Models\Profile;
use App\Models\Project;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

        $photos = Photo::latest()->get();
        $projects = Project::latest()->get();
        $messages = ContactMessage::latest()->take(20)->get();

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

        $photoCategories = [
            'Setup & Code',
            'Bảo mật & CTF',
            'Dự án',
            'Cá nhân & Đời sống',
        ];

        return view('portfolio.index', compact(
            'profile',
            'photos',
            'projects',
            'messages',
            'skills',
            'focusAreas',
            'photoCategories'
        ));
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
        ], [
            'avatar.required' => 'Vui lòng chọn một file ảnh làm avatar.',
            'avatar.image' => 'File tải lên phải là định dạng hình ảnh.',
            'avatar.mimes' => 'Chỉ hỗ trợ ảnh JPG, PNG, WEBP hoặc GIF.',
            'avatar.max' => 'Kích thước ảnh tối đa là 8MB.',
        ]);

        $profile = Profile::firstOrFail();
        $this->deleteStoredImage($profile->avatar_path, 'avatars/');

        $path = $this->storeUploadedImage($validated['avatar'], 'avatars', 512);
        $profile->update(['avatar_path' => $path]);

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Đã cập nhật ảnh đại diện thành công!');
    }

    public function removeAvatar(): RedirectResponse
    {
        $profile = Profile::firstOrFail();
        $this->deleteStoredImage($profile->avatar_path, 'avatars/');

        $profile->update(['avatar_path' => null]);

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Đã gỡ ảnh đại diện và quay về avatar mặc định.');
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

    public function storePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'caption' => ['nullable', 'string', 'max:500'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'set_as_avatar' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề cho ảnh.',
            'photo.required' => 'Vui lòng chọn ảnh để tải lên.',
            'photo.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'photo.mimes' => 'Chỉ hỗ trợ định dạng JPG, PNG, WEBP, GIF.',
            'photo.max' => 'Ảnh tải lên không vượt quá 8MB.',
        ]);

        $path = $this->storeUploadedImage($validated['photo'], 'photos', 1280);

        Photo::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'image_path' => $path,
            'is_featured' => false,
        ]);

        if ($request->boolean('set_as_avatar')) {
            $profile = Profile::firstOrFail();
            $this->deleteStoredImage($profile->avatar_path, 'avatars/');
            $profile->update(['avatar_path' => $path]);
        }

        return redirect()
            ->to(route('portfolio.index').'#gallery')
            ->with('success', 'Đã thêm ảnh mới vào thư viện thành công!');
    }

    public function setPhotoAsAvatar(Photo $photo): RedirectResponse
    {
        $profile = Profile::firstOrFail();
        $this->deleteStoredImage($profile->avatar_path, 'avatars/');

        $profile->update(['avatar_path' => $photo->image_path]);

        return redirect()
            ->to(route('portfolio.index').'#gallery')
            ->with('success', 'Đã đặt "'.$photo->title.'" làm ảnh đại diện!');
    }

    public function destroyPhoto(Photo $photo): RedirectResponse
    {
        $profile = Profile::first();

        if ($profile && $profile->avatar_path === $photo->image_path) {
            $profile->update(['avatar_path' => null]);
        }

        $this->deleteStoredImage($photo->image_path);
        $photo->delete();

        return redirect()
            ->to(route('portfolio.index').'#gallery')
            ->with('success', 'Đã xóa ảnh khỏi thư viện.');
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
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

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->storeUploadedImage($request->file('image'), 'projects', 1200);
        }

        Project::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'tech_stack' => $techStack,
            'github_url' => $validated['github_url'] ?? null,
            'demo_url' => $validated['demo_url'] ?? null,
            'image_path' => $imagePath,
            'featured' => true,
        ]);

        return redirect()
            ->to(route('portfolio.index').'#projects')
            ->with('success', 'Đã thêm dự án mới vào danh mục!');
    }

    public function destroyProject(Project $project): RedirectResponse
    {
        $this->deleteStoredImage($project->image_path);
        $project->delete();

        return redirect()
            ->to(route('portfolio.index').'#projects')
            ->with('success', 'Đã xóa dự án thành công.');
    }

    public function storeMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:100'],
            'sender_email' => ['required', 'email', 'max:120'],
            'subject' => ['nullable', 'string', 'max:140'],
            'message' => ['required', 'string', 'max:1500'],
        ], [
            'sender_name.required' => 'Vui lòng nhập tên của bạn.',
            'sender_email.required' => 'Vui lòng nhập email liên hệ.',
            'sender_email.email' => 'Email chưa đúng định dạng.',
            'message.required' => 'Vui lòng nhập nội dung lời nhắn.',
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->to(route('portfolio.index').'#contact')
            ->with('success', 'Cảm ơn bạn! Lời nhắn đã được gửi tới Đặng Minh Trí.');
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()
            ->to(route('portfolio.index').'#contact')
            ->with('success', 'Đã xóa lời nhắn khỏi hộp thư.');
    }

    private function storeUploadedImage(UploadedFile $file, string $folder, int $maxWidth = 1280): string
    {
        if (! $this->isServerless()) {
            return $file->store($folder, 'public');
        }

        return $this->encodeImageAsDataUri($file, $maxWidth);
    }

    private function deleteStoredImage(?string $path, ?string $expectedPrefix = null): void
    {
        if (! $path || str_starts_with($path, 'data:') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if ($expectedPrefix !== null && ! str_starts_with($path, $expectedPrefix)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    private function isServerless(): bool
    {
        return (bool) (env('VERCEL') || getenv('VERCEL'));
    }

    private function encodeImageAsDataUri(UploadedFile $file, int $maxWidth): string
    {
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $raw = file_get_contents($file->getRealPath());

        if ($raw === false) {
            return '';
        }

        // Preserve animated GIFs directly
        if ($mime === 'image/gif' || ! function_exists('imagecreatefromstring')) {
            return 'data:'.$mime.';base64,'.base64_encode($raw);
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return 'data:'.$mime.';base64,'.base64_encode($raw);
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($source);
            $source = $resized;
        }

        ob_start();
        if ($mime === 'image/png') {
            imagepng($source, null, 7);
            $outMime = 'image/png';
        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
            imagewebp($source, null, 82);
            $outMime = 'image/webp';
        } else {
            imagejpeg($source, null, 82);
            $outMime = 'image/jpeg';
        }
        $encoded = ob_get_clean();
        imagedestroy($source);

        if (! $encoded) {
            return 'data:'.$mime.';base64,'.base64_encode($raw);
        }

        return 'data:'.$outMime.';base64,'.base64_encode($encoded);
    }
}
