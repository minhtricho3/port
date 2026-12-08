@extends('layouts.app')

@section('title', $profile->display_name . ' (' . $profile->full_name . ') — Code & An ninh mạng')

@section('content')
    @php
        $terminalPayload = [
            'displayName' => $profile->display_name,
            'fullName' => $profile->full_name,
            'birthday' => $profile->birthday,
            'headline' => $profile->headline,
            'status' => $profile->status_text,
            'hobbies' => $profile->hobbies ?? [],
            'facebook' => $profile->facebook_handle,
            'discord' => $profile->discord_handle,
            'email' => $profile->email,
        ];
    @endphp

    {{-- Sticky Top Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-[#060a12]/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="#top" class="group flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-emerald-500/30 bg-emerald-500/10 font-mono text-sm font-bold text-emerald-400 transition group-hover:border-emerald-400 group-hover:bg-emerald-500/20">
                    TD
                </span>
                <div class="leading-tight">
                    <div class="font-display text-sm font-bold tracking-tight text-white">
                        {{ $profile->display_name }}
                        <span class="font-mono text-xs font-normal text-emerald-400">~/sec</span>
                    </div>
                    <div class="font-mono text-[11px] text-slate-400">{{ $profile->discord_handle }}</div>
                </div>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                <a href="#about" class="rounded-lg px-3 py-1.5 text-sm text-slate-300 transition hover:bg-slate-800/70 hover:text-white">Giới thiệu</a>
                <a href="#skills" class="rounded-lg px-3 py-1.5 text-sm text-slate-300 transition hover:bg-slate-800/70 hover:text-white">Kỹ năng</a>
                <a href="#gallery" class="rounded-lg px-3 py-1.5 text-sm text-slate-300 transition hover:bg-slate-800/70 hover:text-white">
                    Thư viện ảnh
                    <span class="ml-1 rounded-full bg-emerald-500/15 px-1.5 py-0.5 font-mono text-[10px] text-emerald-300">{{ $photos->count() }}</span>
                </a>
                <a href="#projects" class="rounded-lg px-3 py-1.5 text-sm text-slate-300 transition hover:bg-slate-800/70 hover:text-white">Dự án</a>
                <a href="#contact" class="rounded-lg px-3 py-1.5 text-sm text-slate-300 transition hover:bg-slate-800/70 hover:text-white">Liên hệ</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="#gallery" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-3 py-1.5 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-500/25">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Thêm ảnh
                </a>
                <button type="button" data-open-modal="edit-profile-modal" class="hidden items-center gap-1.5 rounded-xl border border-slate-700/80 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:border-slate-600 hover:text-white sm:inline-flex">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    Sửa hồ sơ
                </button>
                <button type="button" data-open-modal="inbox-modal" class="relative inline-flex items-center gap-1.5 rounded-xl border border-slate-700/80 bg-slate-900/80 px-2.5 py-1.5 text-xs font-medium text-slate-300 transition hover:border-cyan-500/40 hover:text-cyan-300" title="Hộp thư lời nhắn">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                    @if ($messages->count() > 0)
                        <span class="rounded-full bg-cyan-500/20 px-1.5 py-0.2 font-mono text-[10px] font-bold text-cyan-300">{{ $messages->count() }}</span>
                    @endif
                </button>
            </div>
        </div>
    </header>

    <main id="top" class="mx-auto max-w-6xl space-y-24 px-4 py-10 sm:px-6 sm:py-14">
        {{-- Validation Errors Banner if any --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-rose-500/40 bg-rose-950/40 px-5 py-4 text-sm text-rose-200">
                <div class="font-semibold text-rose-300">Có lỗi xảy ra khi xử lý dữ liệu:</div>
                <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs text-rose-200/90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- HERO SECTION --}}
        <section id="about" class="grid items-start gap-8 lg:grid-cols-12">
            {{-- Left Intro --}}
            <div class="space-y-6 lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-1.5 text-xs font-medium text-emerald-300">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    {{ $profile->status_text }}
                </div>

                <div class="space-y-3">
                    <p class="font-mono text-sm tracking-wide text-cyan-400">
                        &gt; Xin chào, mình là
                    </p>
                    <h1 class="font-display text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-[3.4rem] lg:leading-[1.1]">
                        {{ $profile->full_name }}
                        <span class="mt-1 block bg-gradient-to-r from-emerald-400 via-cyan-300 to-sky-400 bg-clip-text text-2xl font-semibold text-transparent sm:text-3xl">
                            {{ $profile->display_name }} — {{ $profile->headline }}
                        </span>
                    </h1>
                </div>

                {{-- Personal Metadata Pills --}}
                <div class="flex flex-wrap items-center gap-2.5 text-xs font-medium text-slate-300">
                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-1.5">
                        <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        Sinh nhật: <strong class="font-mono text-white">{{ $profile->birthday }}</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-1.5">
                        <svg class="h-3.5 w-3.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        {{ $profile->location }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-1.5">
                        <svg class="h-3.5 w-3.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        Code • Bảo mật • An ninh mạng
                    </span>
                </div>

                <p class="max-w-2xl text-base leading-relaxed text-slate-300/95">
                    {{ $profile->bio }}
                </p>

                {{-- Hobbies / Interests --}}
                <div class="space-y-2.5">
                    <div class="font-mono text-xs uppercase tracking-widest text-slate-400">Sở thích & Đam mê</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach (($profile->hobbies ?? []) as $hobby)
                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-500/20 bg-emerald-500/[0.08] px-3 py-1 text-xs font-medium text-emerald-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                {{ $hobby }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Instant Contact Quick Actions --}}
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    {{-- Discord Click-to-Copy Primary CTA --}}
                    <button
                        type="button"
                        data-copy-text="{{ $profile->discord_handle }}"
                        data-copy-label="Discord"
                        class="group inline-flex cursor-pointer items-center gap-2.5 rounded-xl border border-indigo-400/40 bg-indigo-500/20 px-4 py-2.5 text-sm font-semibold text-indigo-100 shadow-lg shadow-indigo-950/50 transition hover:-translate-y-0.5 hover:border-indigo-400 hover:bg-indigo-500/30"
                    >
                        <svg class="h-4 w-4 text-indigo-300" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.028Z" />
                        </svg>
                        <span>Discord: <span class="font-mono text-white">{{ $profile->discord_handle }}</span></span>
                        <span data-copy-status class="rounded-md bg-indigo-950/80 px-2 py-0.5 font-mono text-[11px] text-indigo-200 transition group-hover:bg-indigo-900">Click copy</span>
                    </button>

                    {{-- Facebook Link --}}
                    <a
                        href="{{ $profile->facebook_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl border border-sky-500/35 bg-sky-500/15 px-4 py-2.5 text-sm font-semibold text-sky-100 transition hover:-translate-y-0.5 hover:border-sky-400 hover:bg-sky-500/25"
                    >
                        <svg class="h-4 w-4 text-sky-400" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12Z" />
                        </svg>
                        <span>Facebook</span>
                    </a>

                    {{-- Email Link --}}
                    <a
                        href="mailto:{{ $profile->email }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-500/35 bg-emerald-500/15 px-4 py-2.5 text-sm font-semibold text-emerald-100 transition hover:-translate-y-0.5 hover:border-emerald-400 hover:bg-emerald-500/25"
                    >
                        <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <span>Gửi Email</span>
                    </a>
                </div>
            </div>

            {{-- Right Profile Card + Interactive Terminal --}}
            <div class="space-y-5 lg:col-span-5">
                {{-- Avatar & Quick Identity Card --}}
                <div class="glass-panel glow-emerald relative overflow-hidden rounded-3xl border border-slate-800/90 p-5">
                    <div class="flex items-center gap-4">
                        <div class="group relative shrink-0">
                            @if ($profile->avatar_url)
                                <img
                                    src="{{ $profile->avatar_url }}"
                                    alt="{{ $profile->full_name }}"
                                    class="h-24 w-24 rounded-2xl border-2 border-emerald-400/50 object-cover shadow-lg shadow-emerald-950/60"
                                >
                            @else
                                <div class="flex h-24 w-24 items-center justify-center rounded-2xl border-2 border-emerald-500/40 bg-gradient-to-br from-emerald-500/20 via-slate-900 to-cyan-500/20 font-display text-3xl font-bold text-emerald-300 shadow-inner">
                                    TD
                                </div>
                            @endif

                            <button
                                type="button"
                                data-open-modal="avatar-modal"
                                class="absolute -right-1.5 -bottom-1.5 flex h-8 w-8 cursor-pointer items-center justify-center rounded-xl border border-emerald-400/60 bg-slate-950 text-emerald-300 shadow-lg transition hover:scale-105 hover:bg-emerald-500 hover:text-slate-950"
                                title="Thêm / Đổi ảnh đại diện"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                                </svg>
                            </button>
                        </div>

                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="truncate font-display text-lg font-bold text-white">{{ $profile->full_name }}</h2>
                                <span class="rounded-md border border-cyan-500/30 bg-cyan-500/10 px-2 py-0.5 font-mono text-[11px] text-cyan-300">SEC</span>
                            </div>
                            <div class="font-mono text-xs text-slate-400">
                                DOB: <span class="text-slate-200">{{ $profile->birthday }}</span>
                            </div>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <button
                                    type="button"
                                    data-open-modal="avatar-modal"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-emerald-500/35 bg-emerald-500/15 px-2.5 py-1 text-xs font-medium text-emerald-300 transition hover:bg-emerald-500/25"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>
                                    {{ $profile->avatar_url ? 'Đổi avatar' : 'Tải ảnh đại diện' }}
                                </button>
                                <a href="#gallery" class="inline-flex items-center gap-1 rounded-lg border border-slate-700 bg-slate-900/70 px-2.5 py-1 text-xs font-medium text-slate-300 transition hover:border-slate-600 hover:text-white">
                                    Kho ảnh ({{ $photos->count() }})
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Interactive Cyber Terminal --}}
                <div class="glass-panel glow-cyan overflow-hidden rounded-3xl border border-slate-800/90">
                    <div class="flex items-center justify-between border-b border-slate-800/80 bg-slate-950/80 px-4 py-2.5">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                            <span class="ml-2 font-mono text-xs text-slate-400">tri@sec-lab: ~</span>
                        </div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-emerald-400/80">interactive bash</span>
                    </div>

                    <div id="terminal-output" class="terminal-scroll h-52 space-y-2 overflow-y-auto p-4 font-mono text-xs">
                        <div class="font-semibold text-emerald-400">tri@sec-lab:~$ whoami</div>
                        <div class="text-slate-200">
                            Họ tên    : {{ $profile->full_name }} ({{ $profile->display_name }})<br>
                            Ngày sinh : {{ $profile->birthday }}<br>
                            Đam mê    : Code • Bảo mật • An ninh mạng<br>
                            Discord   : {{ $profile->discord_handle }}
                        </div>
                        <div class="text-slate-400">Gõ lệnh <span class="text-cyan-300">help</span> hoặc bấm nhanh các lệnh bên dưới để khám phá...</div>
                    </div>

                    <div class="border-t border-slate-800/70 bg-slate-950/60 px-3 py-2">
                        <div class="mb-2 flex flex-wrap gap-1.5">
                            @foreach (['help', 'whoami', 'hobbies', 'skills', 'contact', 'discord', 'clear'] as $cmd)
                                <button
                                    type="button"
                                    data-terminal-cmd="{{ $cmd }}"
                                    class="cursor-pointer rounded-md border border-slate-800 bg-slate-900/90 px-2 py-0.5 font-mono text-[11px] text-slate-300 transition hover:border-emerald-500/40 hover:text-emerald-300"
                                >
                                    {{ $cmd }}
                                </button>
                            @endforeach
                        </div>
                        <form id="terminal-form" class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold text-emerald-400">$</span>
                            <input
                                id="terminal-input"
                                type="text"
                                autocomplete="off"
                                placeholder="Nhập lệnh (vd: discord, skills, contact)..."
                                class="w-full bg-transparent font-mono text-xs text-white placeholder-slate-500 focus:outline-none"
                            >
                        </form>
                    </div>
                </div>

                <script id="terminal-profile-data" type="application/json">@json($terminalPayload)</script>
            </div>
        </section>

        {{-- FOCUS AREAS (SUGGESTED CYBERSECURITY SECTIONS) --}}
        <section class="space-y-6">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs uppercase tracking-widest text-emerald-400">// Lĩnh vực tập trung</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Định hướng Code & An ninh mạng</h2>
                </div>
                <p class="text-sm text-slate-400">Kết hợp tư duy phát triển phần mềm cùng góc nhìn bảo mật chủ động.</p>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($focusAreas as $area)
                    <div class="glass-panel group rounded-2xl border border-slate-800/90 p-6 transition hover:-translate-y-1 hover:border-emerald-500/40">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold text-emerald-400">MODULE // {{ $area['code'] }}</span>
                            <span class="h-2 w-2 rounded-full bg-cyan-400/70 transition group-hover:scale-125 group-hover:bg-emerald-400"></span>
                        </div>
                        <h3 class="mt-4 font-display text-lg font-bold text-white">{{ $area['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $area['description'] }}</p>
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach ($area['tags'] as $tag)
                                <span class="rounded-md border border-slate-800 bg-slate-900/90 px-2 py-0.5 font-mono text-[11px] text-cyan-300">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- SKILLS & TECH STACK --}}
        <section id="skills" class="scroll-mt-24 space-y-6">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-cyan-400">// Technical Stack</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Kỹ năng & Công cụ</h2>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($skills as $group)
                    <div class="glass-panel rounded-3xl border border-slate-800/90 p-6 sm:p-7">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl border {{ $group['accent'] === 'emerald' ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-400' : 'border-cyan-500/30 bg-cyan-500/10 text-cyan-400' }}">
                                @if ($group['icon'] === 'code')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                    </svg>
                                @endif
                            </div>
                            <h3 class="font-display text-lg font-bold text-white">{{ $group['group'] }}</h3>
                        </div>

                        <div class="space-y-4">
                            @foreach ($group['items'] as $skill)
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-medium text-slate-200">{{ $skill['name'] }}</span>
                                        <div class="flex items-center gap-2">
                                            <span class="rounded bg-slate-900 px-1.5 py-0.5 font-mono text-[10px] text-slate-400">{{ $skill['tag'] }}</span>
                                            <span class="font-mono text-xs {{ $group['accent'] === 'emerald' ? 'text-emerald-400' : 'text-cyan-400' }}">{{ $skill['level'] }}%</span>
                                        </div>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-slate-900">
                                        <div
                                            class="h-full rounded-full {{ $group['accent'] === 'emerald' ? 'bg-gradient-to-r from-emerald-500 to-teal-300' : 'bg-gradient-to-r from-cyan-500 to-sky-300' }}"
                                            style="width: {{ $skill['level'] }}%"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- PHOTO GALLERY & UPLOAD SECTION ("chỗ add ảnh") --}}
        <section id="gallery" class="scroll-mt-24 space-y-7">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs uppercase tracking-widest text-emerald-400">// Media & Photo Vault</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Thư viện ảnh & Tải ảnh lên</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Lưu trữ ảnh góc setup, chứng chỉ CTF, dự án hoặc ảnh cá nhân. Hỗ trợ kéo-thả, xem ảnh lớn và đặt làm avatar nhanh.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" data-gallery-filter="all" class="cursor-pointer rounded-xl border border-emerald-500/40 bg-emerald-500/20 px-3 py-1.5 text-xs font-medium text-emerald-300 transition">
                        Tất cả ({{ $photos->count() }})
                    </button>
                    @foreach ($photoCategories as $cat)
                        <button type="button" data-gallery-filter="{{ $cat }}" class="cursor-pointer rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-1.5 text-xs font-medium text-slate-400 transition hover:text-slate-200">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Upload Photo Panel --}}
            <div class="glass-panel rounded-3xl border border-emerald-500/25 p-6">
                <form action="{{ route('portfolio.photos.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
                    @csrf
                    {{-- Drag & Drop Zone --}}
                    <div class="lg:col-span-5">
                        <label
                            id="gallery-dropzone"
                            for="gallery-photo-input"
                            class="flex h-full min-h-[210px] cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-700 bg-slate-950/60 p-5 text-center transition hover:border-emerald-400/60 hover:bg-emerald-500/[0.04]"
                        >
                            <input id="gallery-photo-input" name="photo" type="file" accept="image/*" required class="hidden">

                            <div id="gallery-preview-wrapper" class="mb-3 hidden w-full">
                                <img id="gallery-preview-img" src="" alt="Preview" class="mx-auto max-h-40 rounded-xl border border-emerald-500/30 object-cover shadow-lg">
                                <div id="gallery-preview-name" class="mt-2 truncate font-mono text-xs text-emerald-300"></div>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-400">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                            </div>
                            <p class="mt-3 text-sm font-semibold text-white">Kéo & thả ảnh vào đây hoặc bấm để chọn</p>
                            <p class="mt-1 font-mono text-xs text-slate-400">Hỗ trợ JPG, PNG, WEBP, GIF • Tối đa 8MB</p>
                        </label>
                    </div>

                    {{-- Metadata Fields --}}
                    <div class="flex flex-col justify-between space-y-4 lg:col-span-7">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="photo-title" class="mb-1.5 block text-xs font-medium text-slate-300">Tiêu đề ảnh *</label>
                                <input
                                    id="photo-title"
                                    name="title"
                                    type="text"
                                    required
                                    value="{{ old('title') }}"
                                    placeholder="VD: Góc code đêm / CTF Certificate..."
                                    class="w-full rounded-xl border border-slate-700/80 bg-slate-950/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-400 focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="photo-category" class="mb-1.5 block text-xs font-medium text-slate-300">Danh mục</label>
                                <select
                                    id="photo-category"
                                    name="category"
                                    class="w-full rounded-xl border border-slate-700/80 bg-slate-950/80 px-3.5 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none"
                                >
                                    @foreach ($photoCategories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="photo-caption" class="mb-1.5 block text-xs font-medium text-slate-300">Mô tả ngắn (tuỳ chọn)</label>
                            <textarea
                                id="photo-caption"
                                name="caption"
                                rows="2"
                                placeholder="Ghi chú thêm về bức ảnh này..."
                                class="w-full rounded-xl border border-slate-700/80 bg-slate-950/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-400 focus:outline-none"
                            >{{ old('caption') }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-300">
                                <input type="checkbox" name="set_as_avatar" value="1" class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                                <span>Đặt ảnh này làm ảnh đại diện (Avatar) luôn</span>
                            </label>

                            <button
                                type="submit"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-5 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-950/60 transition hover:brightness-110"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                </svg>
                                Tải ảnh lên thư viện
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Gallery Grid --}}
            @if ($photos->isEmpty())
                <div class="glass-panel rounded-3xl border border-dashed border-slate-800 px-6 py-12 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-800 bg-slate-900/90 text-slate-500">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-white">Chưa có ảnh nào trong thư viện</h3>
                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-400">
                        Hãy tải lên bức ảnh đầu tiên của Đặng Minh Trí ở khung phía trên (góc setup, thành tích CTF, ảnh cá nhân hoặc ảnh dự án).
                    </p>
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($photos as $photo)
                        <article
                            data-photo-card
                            data-photo-category="{{ $photo->category }}"
                            class="glass-panel group overflow-hidden rounded-2xl border border-slate-800/90 transition hover:-translate-y-1 hover:border-emerald-500/40"
                        >
                            <div class="relative aspect-[4/3] overflow-hidden bg-slate-950">
                                <img
                                    src="{{ $photo->image_url }}"
                                    alt="{{ $photo->title }}"
                                    loading="lazy"
                                    data-lightbox-trigger
                                    data-src="{{ $photo->image_url }}"
                                    data-title="{{ $photo->title }}"
                                    data-category="{{ $photo->category }}"
                                    data-caption="{{ $photo->caption }}"
                                    data-date="{{ $photo->created_at->format('d/m/Y H:i') }}"
                                    class="h-full w-full cursor-zoom-in object-cover transition duration-500 group-hover:scale-105"
                                >
                                <span class="absolute top-3 left-3 rounded-lg border border-slate-700/80 bg-slate-950/80 px-2.5 py-1 font-mono text-[11px] text-emerald-300 backdrop-blur-md">
                                    {{ $photo->category }}
                                </span>
                                @if ($profile->avatar_path === $photo->image_path)
                                    <span class="absolute top-3 right-3 rounded-lg border border-cyan-400/50 bg-cyan-950/90 px-2 py-1 font-mono text-[10px] font-semibold text-cyan-200">
                                        AVATAR
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-3 p-4">
                                <div>
                                    <h3 class="truncate font-display text-base font-bold text-white">{{ $photo->title }}</h3>
                                    @if ($photo->caption)
                                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-400">{{ $photo->caption }}</p>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between border-t border-slate-800/80 pt-3">
                                    <span class="font-mono text-[11px] text-slate-500">{{ $photo->created_at->format('d/m/Y') }}</span>
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('portfolio.photos.set-avatar', $photo) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="cursor-pointer rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1 text-[11px] font-medium text-slate-300 transition hover:border-cyan-500/40 hover:text-cyan-300">
                                                Đặt avatar
                                            </button>
                                        </form>
                                        <form action="{{ route('portfolio.photos.destroy', $photo) }}" method="POST" onsubmit="return confirm('Xóa ảnh này khỏi thư viện?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer rounded-lg border border-rose-500/30 bg-rose-500/10 px-2.5 py-1 text-[11px] font-medium text-rose-300 transition hover:bg-rose-500/20">
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- PROJECTS & LABS SECTION --}}
        <section id="projects" class="scroll-mt-24 space-y-6">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs uppercase tracking-widest text-cyan-400">// Projects & Security Labs</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Dự án nổi bật & Lab thực hành</h2>
                </div>
                <button
                    type="button"
                    data-open-modal="add-project-modal"
                    class="inline-flex cursor-pointer items-center gap-1.5 self-start rounded-xl border border-cyan-500/40 bg-cyan-500/15 px-4 py-2 text-xs font-semibold text-cyan-200 transition hover:bg-cyan-500/25 sm:self-auto"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Thêm dự án mới
                </button>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($projects as $project)
                    <article class="glass-panel flex flex-col overflow-hidden rounded-3xl border border-slate-800/90 transition hover:-translate-y-1 hover:border-cyan-500/40">
                        @if ($project->image_url)
                            <div class="relative aspect-[16/9] overflow-hidden bg-slate-950">
                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="h-full w-full object-cover">
                                <span class="absolute top-3 left-3 rounded-lg border border-cyan-500/40 bg-slate-950/85 px-2.5 py-1 font-mono text-[11px] font-semibold text-cyan-300">
                                    {{ $project->category }}
                                </span>
                            </div>
                        @else
                            <div class="flex items-center justify-between border-b border-slate-800/80 bg-gradient-to-r from-slate-900/90 via-slate-950 to-emerald-950/30 px-6 py-4">
                                <span class="rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-1 font-mono text-[11px] font-semibold text-cyan-300">
                                    {{ $project->category }}
                                </span>
                                <span class="font-mono text-xs text-slate-500">#{{ str_pad((string) $project->id, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col justify-between space-y-4 p-6">
                            <div>
                                <h3 class="font-display text-xl font-bold text-white">{{ $project->title }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $project->description }}</p>
                            </div>

                            <div class="space-y-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach (($project->tech_stack ?? []) as $tech)
                                        <span class="rounded-md border border-slate-800 bg-slate-900 px-2.5 py-0.5 font-mono text-[11px] text-emerald-300">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="flex items-center justify-between border-t border-slate-800/80 pt-3">
                                    <div class="flex items-center gap-3 text-xs font-medium">
                                        @if ($project->github_url)
                                            <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-slate-300 transition hover:text-emerald-400">
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844a9.59 9.59 0 0 1 2.504.337c1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.02 10.02 0 0 0 22 12.017C22 6.484 17.522 2 12 2Z" clip-rule="evenodd" />
                                                </svg>
                                                Source
                                            </a>
                                        @endif
                                        @if ($project->demo_url)
                                            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-cyan-300 transition hover:text-cyan-200">
                                                Live Demo ↗
                                            </a>
                                        @endif
                                    </div>

                                    <form action="{{ route('portfolio.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Xóa dự án này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cursor-pointer font-mono text-[11px] text-slate-500 transition hover:text-rose-400">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- CONTACT HUB & DIRECT MESSAGE --}}
        <section id="contact" class="scroll-mt-24 space-y-6">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-emerald-400">// Connect With Me</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Liên hệ với Đặng Minh Trí</h2>
                <p class="mt-1 text-sm text-slate-400">Kết nối qua Facebook, bấm copy nhanh Discord hoặc gửi email / lời nhắn trực tiếp bên dưới.</p>
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                {{-- Direct Social Contact Cards --}}
                <div class="space-y-4 lg:col-span-5">
                    {{-- Facebook --}}
                    <a
                        href="{{ $profile->facebook_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="glass-panel group flex items-center justify-between rounded-2xl border border-slate-800/90 p-5 transition hover:-translate-y-0.5 hover:border-sky-500/50"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-sky-500/30 bg-sky-500/15 text-sky-400">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12Z" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-medium text-slate-400">Facebook</div>
                                <div class="font-mono text-sm font-semibold text-white group-hover:text-sky-300">{{ $profile->facebook_handle }}</div>
                            </div>
                        </div>
                        <span class="rounded-lg border border-slate-800 bg-slate-900 px-2.5 py-1 text-xs text-slate-400 transition group-hover:border-sky-500/40 group-hover:text-sky-300">Mở ↗</span>
                    </a>

                    {{-- Discord Click-to-Copy Card --}}
                    <button
                        type="button"
                        data-copy-text="{{ $profile->discord_handle }}"
                        data-copy-label="Discord"
                        class="glass-panel group flex w-full cursor-pointer items-center justify-between rounded-2xl border border-indigo-500/35 p-5 text-left transition hover:-translate-y-0.5 hover:border-indigo-400"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-indigo-500/35 bg-indigo-500/15 text-indigo-300">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.028Z" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-medium text-slate-400">Discord (Bấm để copy)</div>
                                <div class="font-mono text-sm font-semibold text-white group-hover:text-indigo-300">{{ $profile->discord_handle }}</div>
                            </div>
                        </div>
                        <span data-copy-status class="rounded-lg border border-indigo-500/35 bg-indigo-500/15 px-2.5 py-1 font-mono text-xs text-indigo-200 transition group-hover:bg-indigo-500/25">Copy</span>
                    </button>

                    {{-- Email Card with mailto + copy --}}
                    <div class="glass-panel flex items-center justify-between rounded-2xl border border-slate-800/90 p-5 transition hover:border-emerald-500/40">
                        <a href="mailto:{{ $profile->email }}" class="flex min-w-0 items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-emerald-500/30 bg-emerald-500/15 text-emerald-400">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-medium text-slate-400">Email</div>
                                <div class="truncate font-mono text-sm font-semibold text-white hover:text-emerald-300">{{ $profile->email }}</div>
                            </div>
                        </a>
                        <button
                            type="button"
                            data-copy-text="{{ $profile->email }}"
                            data-copy-label="Email"
                            class="ml-2 shrink-0 cursor-pointer rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1 font-mono text-xs text-slate-300 transition hover:border-emerald-500/40 hover:text-emerald-300"
                        >
                            <span data-copy-status>Copy</span>
                        </button>
                    </div>
                </div>

                {{-- Direct Message Form --}}
                <div class="glass-panel rounded-3xl border border-slate-800/90 p-6 lg:col-span-7">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="font-display text-lg font-bold text-white">Gửi lời nhắn nhanh</h3>
                        <button type="button" data-open-modal="inbox-modal" class="cursor-pointer font-mono text-xs text-cyan-400 hover:underline">
                            Xem hộp thư ({{ $messages->count() }})
                        </button>
                    </div>

                    <form action="{{ route('portfolio.messages.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="sender_name" class="mb-1.5 block text-xs font-medium text-slate-300">Tên của bạn *</label>
                                <input id="sender_name" name="sender_name" type="text" required value="{{ old('sender_name') }}" placeholder="Nguyễn Văn A" class="w-full rounded-xl border border-slate-700/80 bg-slate-950/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-400 focus:outline-none">
                            </div>
                            <div>
                                <label for="sender_email" class="mb-1.5 block text-xs font-medium text-slate-300">Email liên hệ *</label>
                                <input id="sender_email" name="sender_email" type="email" required value="{{ old('sender_email') }}" placeholder="ban@example.com" class="w-full rounded-xl border border-slate-700/80 bg-slate-950/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-400 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="mb-1.5 block text-xs font-medium text-slate-300">Chủ đề</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="Trao đổi về dự án / Bảo mật / Giao lưu..." class="w-full rounded-xl border border-slate-700/80 bg-slate-950/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-400 focus:outline-none">
                        </div>

                        <div>
                            <label for="message" class="mb-1.5 block text-xs font-medium text-slate-300">Nội dung *</label>
                            <textarea id="message" name="message" rows="3" required placeholder="Nhập lời nhắn gửi tới Đặng Minh Trí..." class="w-full rounded-xl border border-slate-700/80 bg-slate-950/80 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-400 focus:outline-none">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-emerald-500 px-5 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-emerald-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                            </svg>
                            Gửi lời nhắn
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="mt-12 border-t border-slate-800/80 bg-slate-950/60">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-6 text-xs text-slate-400 sm:flex-row sm:px-6">
            <div>
                © {{ now()->year }} <strong class="text-white">{{ $profile->full_name }}</strong> ({{ $profile->display_name }}). Built with Laravel & Tailwind CSS.
            </div>
            <div class="flex items-center gap-4 font-mono">
                <a href="{{ $profile->facebook_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-sky-400">Facebook</a>
                <button type="button" data-copy-text="{{ $profile->discord_handle }}" data-copy-label="Discord" class="cursor-pointer hover:text-indigo-400">Discord: {{ $profile->discord_handle }}</button>
                <a href="mailto:{{ $profile->email }}" class="hover:text-emerald-400">Email</a>
            </div>
        </div>
    </footer>

    @include('portfolio.partials.modals')
@endsection
