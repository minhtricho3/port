{{-- Avatar Upload Modal --}}
<div id="avatar-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="glass-panel w-full max-w-md rounded-3xl border border-slate-700/80 p-6 shadow-2xl">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-display text-lg font-bold text-white">Cập nhật ảnh đại diện</h3>
            <button type="button" data-close-modal class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white">✕</button>
        </div>

        <form action="{{ route('portfolio.avatar.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <label id="avatar-dropzone" for="avatar-file-input" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-700 bg-slate-950/70 p-6 text-center transition hover:border-emerald-400/60">
                <input id="avatar-file-input" type="file" name="avatar" accept="image/*" required class="hidden">

                <div id="avatar-preview-wrapper" class="mb-3 hidden text-center">
                    <img id="avatar-preview-img" src="" alt="Avatar Preview" class="mx-auto h-28 w-28 rounded-2xl border-2 border-emerald-400/60 object-cover">
                    <div id="avatar-preview-name" class="mt-2 font-mono text-xs text-emerald-300"></div>
                </div>

                <span class="text-sm font-medium text-white">Bấm hoặc kéo thả ảnh đại diện</span>
                <span class="mt-1 font-mono text-xs text-slate-400">JPG, PNG, WEBP, GIF • Tối đa 8MB</span>
            </label>

            <div class="flex items-center justify-between gap-2">
                <button type="submit" class="flex-1 cursor-pointer rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-emerald-400">
                    Lưu ảnh đại diện
                </button>
                <button type="button" data-close-modal class="cursor-pointer rounded-xl border border-slate-700 px-4 py-2.5 text-sm text-slate-300 hover:bg-slate-800">
                    Hủy
                </button>
            </div>
        </form>

        @if ($profile->avatar_url)
            <form action="{{ route('portfolio.avatar.remove') }}" method="POST" class="mt-3 border-t border-slate-800 pt-3 text-center">
                @csrf
                @method('DELETE')
                <button type="submit" class="cursor-pointer text-xs font-medium text-rose-400 hover:text-rose-300">
                    Gỡ ảnh đại diện hiện tại
                </button>
            </form>
        @endif
    </div>
</div>

{{-- Edit Profile Modal --}}
<div id="edit-profile-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="glass-panel max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl border border-slate-700/80 p-6 shadow-2xl">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-display text-lg font-bold text-white">Chỉnh sửa thông tin cá nhân</h3>
            <button type="button" data-close-modal class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white">✕</button>
        </div>

        <form action="{{ route('portfolio.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Họ và tên</label>
                    <input type="text" name="full_name" required value="{{ $profile->full_name }}" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Tên hiển thị (Nickname)</label>
                    <input type="text" name="display_name" required value="{{ $profile->display_name }}" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Ngày sinh</label>
                    <input type="text" name="birthday" required value="{{ $profile->birthday }}" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Vị trí</label>
                    <input type="text" name="location" value="{{ $profile->location }}" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs text-slate-300">Tiêu đề (Headline)</label>
                <input type="text" name="headline" required value="{{ $profile->headline }}" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-xs text-slate-300">Trạng thái hiện tại</label>
                <input type="text" name="status_text" required value="{{ $profile->status_text }}" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-xs text-slate-300">Sở thích (cách nhau bằng dấu phẩy)</label>
                <input type="text" name="hobbies_text" required value="{{ implode(', ', $profile->hobbies ?? []) }}" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-xs text-slate-300">Giới thiệu bản thân (Bio)</label>
                <textarea name="bio" rows="3" required class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">{{ $profile->bio }}</textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-modal class="cursor-pointer rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Hủy</button>
                <button type="submit" class="cursor-pointer rounded-xl bg-emerald-500 px-5 py-2 text-sm font-bold text-slate-950 hover:bg-emerald-400">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

{{-- Add Project Modal --}}
<div id="add-project-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="glass-panel max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl border border-slate-700/80 p-6 shadow-2xl">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-display text-lg font-bold text-white">Thêm dự án / Security Lab</h3>
            <button type="button" data-close-modal class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white">✕</button>
        </div>

        <form action="{{ route('portfolio.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Tên dự án *</label>
                    <input type="text" name="title" required placeholder="VD: Web Vulnerability Scanner" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Phân loại</label>
                    <select name="category" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none">
                        <option value="An ninh mạng">An ninh mạng</option>
                        <option value="Bảo mật">Bảo mật</option>
                        <option value="Web Dev">Web Dev</option>
                        <option value="CTF">CTF</option>
                        <option value="Tooling">Tooling</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs text-slate-300">Công nghệ sử dụng (cách nhau bằng dấu phẩy) *</label>
                <input type="text" name="tech_stack_text" required placeholder="Laravel, Python, Nmap, Tailwind" class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-xs text-slate-300">Mô tả dự án *</label>
                <textarea name="description" rows="3" required placeholder="Mô tả chức năng, mục tiêu bảo mật hoặc kết quả đạt được..." class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none"></textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Link GitHub (tuỳ chọn)</label>
                    <input type="url" name="github_url" placeholder="https://github.com/..." class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Link Demo (tuỳ chọn)</label>
                    <input type="url" name="demo_url" placeholder="https://..." class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs text-slate-300">Ảnh bìa dự án (tuỳ chọn)</label>
                <label id="project-dropzone" for="project-image-input" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-700 bg-slate-950/70 p-4 text-center transition hover:border-cyan-400/60">
                    <input id="project-image-input" type="file" name="image" accept="image/*" class="hidden">
                    <div id="project-preview-wrapper" class="mb-2 hidden">
                        <img id="project-preview-img" src="" alt="Project Preview" class="mx-auto max-h-28 rounded-lg object-cover">
                        <div id="project-preview-name" class="mt-1 font-mono text-[11px] text-cyan-300"></div>
                    </div>
                    <span class="text-xs text-slate-300">Bấm hoặc kéo thả ảnh bìa dự án</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-modal class="cursor-pointer rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Hủy</button>
                <button type="submit" class="cursor-pointer rounded-xl bg-cyan-400 px-5 py-2 text-sm font-bold text-slate-950 hover:bg-cyan-300">Thêm dự án</button>
            </div>
        </form>
    </div>
</div>

{{-- Inbox Modal --}}
<div id="inbox-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="glass-panel max-h-[85vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-slate-700/80 p-6 shadow-2xl">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="font-display text-lg font-bold text-white">Hộp thư lời nhắn ({{ $messages->count() }})</h3>
                <p class="text-xs text-slate-400">Các lời nhắn khách gửi trực tiếp từ form liên hệ.</p>
            </div>
            <button type="button" data-close-modal class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white">✕</button>
        </div>

        @if ($messages->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-800 p-8 text-center text-sm text-slate-400">
                Chưa có lời nhắn nào được gửi tới.
            </div>
        @else
            <div class="space-y-3">
                @foreach ($messages as $msg)
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $msg->sender_name }}</div>
                                <div class="font-mono text-xs text-emerald-400">{{ $msg->sender_email }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-[11px] text-slate-500">{{ $msg->created_at->format('d/m/Y H:i') }}</span>
                                <form action="{{ route('portfolio.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Xóa lời nhắn này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cursor-pointer rounded-md border border-rose-500/30 bg-rose-500/10 px-2 py-0.5 text-[11px] text-rose-300 hover:bg-rose-500/20">Xóa</button>
                                </form>
                            </div>
                        </div>
                        @if ($msg->subject)
                            <div class="mt-2 text-xs font-semibold text-cyan-300">Chủ đề: {{ $msg->subject }}</div>
                        @endif
                        <p class="mt-1.5 whitespace-pre-line text-sm text-slate-300">{{ $msg->message }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Lightbox Modal --}}
<div id="lightbox-modal" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/90 p-4 backdrop-blur-md">
    <div class="relative w-full max-w-4xl overflow-hidden rounded-3xl border border-slate-700/80 bg-slate-950 shadow-2xl">
        <button type="button" data-close-modal class="absolute top-3 right-3 z-10 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-slate-700 bg-slate-950/90 text-slate-200 hover:border-emerald-400 hover:text-white">✕</button>
        <div class="flex max-h-[70vh] items-center justify-center bg-black/60">
            <img id="lightbox-img" src="" alt="" class="max-h-[70vh] w-auto object-contain">
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-800 p-5">
            <div>
                <div class="flex items-center gap-2">
                    <h4 id="lightbox-title" class="font-display text-lg font-bold text-white"></h4>
                    <span id="lightbox-category" class="rounded-md bg-emerald-500/15 px-2 py-0.5 font-mono text-[11px] text-emerald-300"></span>
                </div>
                <p id="lightbox-caption" class="mt-1 text-sm text-slate-400"></p>
            </div>
            <span id="lightbox-date" class="font-mono text-xs text-slate-500"></span>
        </div>
    </div>
</div>
