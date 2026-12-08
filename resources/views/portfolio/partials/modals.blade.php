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

        <form action="{{ route('portfolio.projects.store') }}" method="POST" class="space-y-4">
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

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-modal class="cursor-pointer rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Hủy</button>
                <button type="submit" class="cursor-pointer rounded-xl bg-cyan-400 px-5 py-2 text-sm font-bold text-slate-950 hover:bg-cyan-300">Thêm dự án</button>
            </div>
        </form>
    </div>
</div>
