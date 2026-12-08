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
            'zalo' => '0349804511',
            'email' => $profile->email,
        ];
    @endphp

    {{-- Sticky Top Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-[#060a12]/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="#top" class="group flex items-center gap-2.5">
                <img
                    src="{{ $profile->avatar_url }}"
                    alt="{{ $profile->full_name }}"
                    class="h-9 w-9 rounded-xl border border-emerald-500/40 object-cover object-[64%_22%] transition group-hover:border-emerald-400"
                >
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
                <a href="#projects" class="rounded-lg px-3 py-1.5 text-sm text-slate-300 transition hover:bg-slate-800/70 hover:text-white">Dự án</a>
                <a href="#contact" class="rounded-lg px-3 py-1.5 text-sm text-slate-300 transition hover:bg-slate-800/70 hover:text-white">Liên hệ</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="mailto:{{ $profile->email }}" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-3 py-1.5 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-500/25">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                    Liên hệ
                </a>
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

                    {{-- Zalo Link --}}
                    <a
                        href="https://zalo.me/0349804511"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl border border-blue-500/35 bg-blue-500/15 px-4 py-2.5 text-sm font-semibold text-blue-100 transition hover:-translate-y-0.5 hover:border-blue-400 hover:bg-blue-500/25"
                    >
                        <span class="flex h-4 w-4 items-center justify-center rounded bg-blue-500 font-mono text-[10px] font-bold text-white">Z</span>
                        <span>Zalo</span>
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
                {{-- Static JPG Avatar & Identity Card --}}
                <div class="glass-panel glow-emerald relative overflow-hidden rounded-3xl border border-slate-800/90 p-5">
                    <div class="flex items-center gap-4">
                        <div class="relative shrink-0">
                            <img
                                src="{{ $profile->avatar_url }}"
                                alt="{{ $profile->full_name }}"
                                class="h-24 w-24 rounded-2xl border-2 border-emerald-400/50 object-cover object-[64%_22%] shadow-lg shadow-emerald-950/60"
                            >
                            <span class="absolute -right-1 -bottom-1 flex h-4 w-4">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex h-4 w-4 rounded-full border-2 border-slate-950 bg-emerald-400"></span>
                            </span>
                        </div>

                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="truncate font-display text-lg font-bold text-white">{{ $profile->full_name }}</h2>
                                <span class="rounded-md border border-cyan-500/30 bg-cyan-500/10 px-2 py-0.5 font-mono text-[11px] text-cyan-300">SEC</span>
                            </div>
                            <div class="font-mono text-xs text-slate-400">
                                DOB: <span class="text-slate-200">{{ $profile->birthday }}</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="inline-flex items-center gap-1 rounded-lg border border-emerald-500/25 bg-emerald-500/10 px-2.5 py-1 font-mono text-[11px] text-emerald-300">
                                    {{ $profile->display_name }}
                                </span>
                                <button
                                    type="button"
                                    data-copy-text="{{ $profile->discord_handle }}"
                                    data-copy-label="Discord"
                                    class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-indigo-500/30 bg-indigo-500/10 px-2.5 py-1 font-mono text-[11px] text-indigo-200 transition hover:border-indigo-400 hover:bg-indigo-500/20"
                                >
                                    <span data-copy-status>{{ $profile->discord_handle }}</span>
                                </button>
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

        {{-- FOCUS AREAS --}}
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

        {{-- PROJECTS SECTION --}}
        <section id="projects" class="scroll-mt-24 space-y-6">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs uppercase tracking-widest text-cyan-400">// Featured Projects</p>
                    <h2 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Dự án nổi bật</h2>
                </div>
                <p class="text-sm text-slate-400">Các nền tảng dịch vụ hạ tầng & hosting mình tham gia xây dựng.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($projects as $project)
                    <article class="glass-panel flex flex-col overflow-hidden rounded-3xl border {{ $project['status_type'] === 'live' ? 'border-emerald-500/35 hover:border-emerald-400/60' : 'border-amber-500/25 hover:border-amber-400/50' }} transition hover:-translate-y-1">
                        <div class="flex items-center justify-between border-b border-slate-800/80 bg-gradient-to-r from-slate-900/90 via-slate-950 to-emerald-950/30 px-6 py-4">
                            <span class="rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-1 font-mono text-[11px] font-semibold text-cyan-300">
                                {{ $project['category'] }}
                            </span>
                            @if ($project['status_type'] === 'live')
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/35 bg-emerald-500/15 px-2.5 py-1 font-mono text-[11px] font-medium text-emerald-300">
                                    <span class="relative flex h-2 w-2">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                                    </span>
                                    {{ $project['status'] }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/35 bg-amber-500/15 px-2.5 py-1 font-mono text-[11px] font-medium text-amber-300">
                                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                                    {{ $project['status'] }}
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col justify-between space-y-5 p-6">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="font-display text-2xl font-bold text-white">{{ $project['title'] }}</h3>
                                    <span class="font-mono text-xs text-slate-500">#{{ $project['code'] }}</span>
                                </div>
                                <p class="mt-2.5 text-sm leading-relaxed text-slate-300/90">{{ $project['description'] }}</p>
                            </div>

                            <div class="space-y-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($project['tags'] as $tag)
                                        <span class="rounded-md border border-slate-800 bg-slate-900 px-2.5 py-0.5 font-mono text-[11px] text-emerald-300">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="border-t border-slate-800/80 pt-4">
                                    @if ($project['url'])
                                        <a
                                            href="{{ $project['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-5 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-950/50 transition hover:brightness-110 sm:w-auto"
                                        >
                                            <span>{{ $project['button_label'] }}</span>
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                            </svg>
                                        </a>
                                    @else
                                        <span class="inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-amber-500/30 bg-amber-500/10 px-5 py-2.5 text-sm font-semibold text-amber-200 sm:w-auto">
                                            <svg class="h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                                            </svg>
                                            <span>{{ $project['button_label'] }}</span>
                                        </span>
                                    @endif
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
                <p class="mt-1 text-sm text-slate-400">Kết nối qua Facebook, Zalo, bấm copy nhanh Discord hoặc gửi email trực tiếp cho mình.</p>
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

                    {{-- Zalo Card with zalo.me link + copy --}}
                    <div class="glass-panel flex items-center justify-between rounded-2xl border border-slate-800/90 p-5 transition hover:border-blue-500/50">
                        <a href="https://zalo.me/0349804511" target="_blank" rel="noopener noreferrer" class="flex min-w-0 items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-blue-500/35 bg-blue-500/15 font-display text-sm font-extrabold text-blue-300">
                                Zalo
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-medium text-slate-400">Zalo</div>
                                <div class="truncate font-mono text-sm font-semibold text-white hover:text-blue-300">0349804511</div>
                            </div>
                        </a>
                        <div class="ml-2 flex shrink-0 items-center gap-1.5">
                            <button
                                type="button"
                                data-copy-text="0349804511"
                                data-copy-label="Zalo"
                                class="cursor-pointer rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1 font-mono text-xs text-slate-300 transition hover:border-blue-500/40 hover:text-blue-300"
                            >
                                <span data-copy-status>Copy</span>
                            </button>
                            <a
                                href="https://zalo.me/0349804511"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="rounded-lg border border-blue-500/35 bg-blue-500/15 px-2.5 py-1 text-xs text-blue-200 transition hover:bg-blue-500/25"
                            >
                                Mở ↗
                            </a>
                        </div>
                    </div>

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

                {{-- Work Inquiry Mail Card --}}
                <div class="glass-panel glow-emerald flex flex-col justify-between rounded-3xl border border-emerald-500/25 p-6 sm:p-8 lg:col-span-7">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 font-mono text-xs text-emerald-300">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            WORK & COLLABORATION
                        </div>

                        <h3 class="font-display text-2xl font-bold text-white">
                            Cần liên hệ công việc hãy gửi thông tin đến mail mình.
                        </h3>

                        <p class="text-sm leading-relaxed text-slate-300">
                            Nếu bạn có nhu cầu trao đổi công việc, hợp tác dự án web, kiểm thử bảo mật hoặc kết nối học hỏi, vui lòng gửi thông tin chi tiết qua email bên dưới — mình sẽ phản hồi sớm nhất có thể.
                        </p>

                        <div class="rounded-2xl border border-slate-800 bg-slate-950/75 p-4">
                            <div class="font-mono text-[11px] uppercase tracking-wider text-slate-400">Email nhận thông tin công việc</div>
                            <div class="mt-1 break-all font-mono text-lg font-bold text-emerald-300">
                                {{ $profile->email }}
                            </div>
                        </div>

                        <ul class="grid gap-2 pt-1 text-xs text-slate-400 sm:grid-cols-2">
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                                Mô tả ngắn về công việc / dự án
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                                Yêu cầu kỹ thuật & thời gian dự kiến
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Thông tin liên hệ phản hồi của bạn
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Hoặc nhắn nhanh qua Discord: <span class="font-mono text-slate-200">{{ $profile->discord_handle }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-3 pt-2">
                        <a
                            href="mailto:{{ $profile->email }}?subject={{ rawurlencode('[Liên hệ công việc] - Gửi Đặng Minh Trí') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-5 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-950/60 transition hover:brightness-110"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            Gửi email ngay
                        </a>

                        <button
                            type="button"
                            data-copy-text="{{ $profile->email }}"
                            data-copy-label="Email"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-700 bg-slate-900/90 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:border-emerald-400/50 hover:text-emerald-300"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                            </svg>
                            <span data-copy-status>Sao chép email</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="mt-12 border-t border-slate-800/80 bg-slate-950/60">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-6 text-xs text-slate-400 sm:flex-row sm:px-6">
            <div>
                © {{ now()->year }} <strong class="text-white">{{ $profile->full_name }}</strong> ({{ $profile->display_name }}).
            </div>
            <div class="flex items-center gap-4 font-mono">
                <a href="{{ $profile->facebook_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-sky-400">Facebook</a>
                <a href="https://zalo.me/0349804511" target="_blank" rel="noopener noreferrer" class="hover:text-blue-400">Zalo: 0349804511</a>
                <button type="button" data-copy-text="{{ $profile->discord_handle }}" data-copy-label="Discord" class="cursor-pointer hover:text-indigo-400">Discord: {{ $profile->discord_handle }}</button>
                <a href="mailto:{{ $profile->email }}" class="hover:text-emerald-400">Email</a>
            </div>
        </div>
    </footer>
@endsection
