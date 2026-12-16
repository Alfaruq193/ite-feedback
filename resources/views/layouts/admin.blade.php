<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'IT Support Feedback Analytics')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function () {
            if (localStorage.getItem('ite_sidebar_collapsed') === '1') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        })();
    </script>
</head>
<body class="h-screen overflow-hidden bg-[#F3F2F1] text-[#252423] antialiased">
    @php
        $userName = auth()->user()?->name ?? 'Admin IT';
        $userInitials = collect(explode(' ', trim($userName)))
            ->filter()
            ->take(2)
            ->map(static fn (string $word): string => strtoupper(substr($word, 0, 1)))
            ->implode('') ?: 'AI';

        $isDashboard = request()->routeIs('admin.dashboard');
        $isAllFeedbacks = request()->routeIs('admin.feedbacks.index') && request('verification_status') !== 'needs_review';
        $isPendingReview = request()->routeIs('admin.feedbacks.index') && request('verification_status') === 'needs_review';
        $isDevices = request()->routeIs('admin.devices.*');
        $isCategories = request()->routeIs('admin.categories.*');
        $isMasterData = request()->routeIs('admin.master-data.*');
        $isQr = request()->routeIs('admin.qr.*');
        $isPassword = request()->routeIs('admin.password.*');

        $activeLinkClass = 'bg-[#EFF6FC] text-[#005A9E] font-semibold ring-1 ring-[#005A9E]/15';
        $inactiveLinkClass = 'text-[#252423]/80 font-medium hover:bg-[#F3F2F1] hover:text-[#252423]';
    @endphp

    <div class="admin-shell flex h-screen overflow-hidden">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            id="mobileSidebarBackdrop"
            onclick="window.closeMobileSidebar()"
            class="no-print fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-[1px] lg:hidden"
        ></div>

        {{-- Floating Rounded Sidebar — White Theme (Pinned in Viewport, Never Scrolls with Page) --}}
        <aside id="mainSidebar" class="no-print cpm-sidebar relative z-30 flex w-64 shrink-0 flex-col text-[#252423]">
            {{-- Handle Tarik / Sembunyikan Sidebar --}}
            <button
                type="button"
                onclick="window.toggleSidebar()"
                title="Sembunyikan / Tarik Sidebar"
                class="absolute top-1/2 -right-4 z-40 hidden h-11 w-4 -translate-y-1/2 cursor-pointer items-center justify-center rounded-r-xl border border-l-0 border-[#E1DFDD] bg-white text-[#605E5C] shadow-md transition hover:bg-[#F8F9FA] hover:text-[#252423] lg:flex"
            >
                <svg id="sidebarPullChevron" class="h-3.5 w-3.5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            {{-- Brand Header --}}
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-t-[26px] px-5 pt-5 pb-3.5 transition hover:bg-[#F8F9FA]">
                <div class="flex shrink-0 items-center justify-center">
                    <img src="{{ asset('images/cpm-logo.png') }}" alt="Logo CPM" class="h-9 w-9 object-contain">
                </div>
                <div class="min-w-0">
                    <div class="truncate text-[9px] font-semibold tracking-widest text-[#005A9E] uppercase">PT. CITRA PALU MINERALS</div>
                    <div class="truncate text-sm leading-tight font-bold text-[#252423]">CPM IT Feedback</div>
                </div>
            </a>

            {{-- Navigation --}}
            <nav class="cpm-sidebar-nav flex-1 space-y-1 overflow-y-auto px-3 py-3 text-sm">
                <div class="px-3.5 pt-1 pb-1.5 text-[11px] font-bold tracking-wider text-[#605E5C]/80 uppercase">
                    Analitik &amp; Laporan
                </div>

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isDashboard ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <rect width="7" height="9" x="3" y="3" rx="1" />
                        <rect width="7" height="5" x="14" y="3" rx="1" />
                        <rect width="7" height="9" x="14" y="12" rx="1" />
                        <rect width="7" height="5" x="3" y="16" rx="1" />
                    </svg>
                    <span class="truncate">Dashboard Analitik</span>
                </a>

                <a
                    href="{{ route('admin.feedbacks.index') }}"
                    class="flex items-center justify-between gap-2 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isAllFeedbacks ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <span class="flex min-w-0 items-center gap-3">
                        <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                            <path d="M12 11h4" />
                            <path d="M12 16h4" />
                            <path d="M8 11h.01" />
                            <path d="M8 16h.01" />
                        </svg>
                        <span class="truncate">Data Feedback</span>
                    </span>
                    <span class="shrink-0 rounded-md px-1.5 py-0.5 text-[10px] font-semibold tabular-nums {{ $isAllFeedbacks ? 'bg-[#005A9E] text-white' : 'bg-[#F3F2F1] text-[#605E5C]' }}">
                        {{ $navTotalFeedbacks ?? 0 }}
                    </span>
                </a>

                <a
                    href="{{ route('admin.feedbacks.index', ['verification_status' => 'needs_review']) }}"
                    class="flex items-center justify-between gap-2 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isPendingReview ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <span class="flex min-w-0 items-center gap-3">
                        <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="12" />
                            <line x1="12" x2="12.01" y1="16" y2="16" />
                        </svg>
                        <span class="truncate">Perlu Verifikasi</span>
                    </span>
                    @if (($navPendingVerifications ?? 0) > 0)
                        <span class="shrink-0 rounded-md bg-[#E66C37] px-1.5 py-0.5 text-[10px] font-bold text-white tabular-nums">
                            {{ $navPendingVerifications }}
                        </span>
                    @else
                        <span class="shrink-0 rounded-md bg-[#F3F2F1] px-1.5 py-0.5 text-[10px] text-[#605E5C] tabular-nums">0</span>
                    @endif
                </a>

                <div class="px-3.5 pt-4 pb-1.5 text-[11px] font-bold tracking-wider text-[#605E5C]/80 uppercase">
                    Administrasi &amp; Akses
                </div>

                <a
                    href="{{ route('admin.devices.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isDevices ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <rect width="18" height="12" x="3" y="4" rx="2" />
                        <line x1="2" x2="22" y1="20" y2="20" />
                    </svg>
                    <span class="truncate">Kategori Device</span>
                </a>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isCategories ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path d="M9 5H2v7l6.29 6.29c.94.94 2.48.94 3.42 0l3.58-3.58c.94-.94.94-2.48 0-3.42L9 5Z" />
                        <path d="M6 9.01V9" />
                        <path d="m15 5 6.3 6.3a2.4 2.4 0 0 1 0 3.4L17 19" />
                    </svg>
                    <span class="truncate">Kategori Issue</span>
                </a>

                <a
                    href="{{ route('admin.master-data.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isMasterData ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <ellipse cx="12" cy="5" rx="9" ry="3" />
                        <path d="M3 5v14a9 3 0 0 0 18 0V5" />
                        <path d="M3 12a9 3 0 0 0 18 0" />
                    </svg>
                    <span class="truncate">Master Data</span>
                </a>

                <a
                    href="{{ route('admin.qr.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isQr ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <rect width="5" height="5" x="3" y="3" rx="1" />
                        <rect width="5" height="5" x="16" y="3" rx="1" />
                        <rect width="5" height="5" x="3" y="16" rx="1" />
                        <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
                        <path d="M21 21v.01" />
                        <path d="M12 7v3a2 2 0 0 1-2 2H7" />
                        <path d="M3 12h.01" />
                        <path d="M12 3h.01" />
                        <path d="M12 16v.01" />
                        <path d="M16 12h1" />
                        <path d="M21 12v.01" />
                        <path d="M12 21v-1" />
                    </svg>
                    <span class="truncate">Manajemen QR</span>
                </a>

                <a
                    href="{{ route('admin.password.edit') }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $isPassword ? $activeLinkClass : $inactiveLinkClass }}"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <span class="truncate">Ubah Password</span>
                </a>

                <a
                    href="{{ route('admin.export', request()->query()) }}"
                    class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 leading-snug transition {{ $inactiveLinkClass }}"
                >
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                    <span class="truncate">Export Data</span>
                </a>
            </nav>

            {{-- Footer Akun (White Card) --}}
            <div class="mx-3 mb-3 rounded-2xl border border-[#E1DFDD] bg-[#F8F9FA] p-3">
                <div class="mb-2.5 flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#005A9E] text-xs font-bold text-white">
                        {{ $userInitials }}
                    </div>
                    <div class="min-w-0">
                        <div class="truncate text-xs font-semibold text-[#252423]">{{ $userName }}</div>
                        <div class="truncate text-[10px] font-medium text-[#005A9E]">&bull; Admin</div>
                    </div>
                </div>
                <a
                    href="{{ route('admin.password.edit') }}"
                    class="mb-1.5 flex w-full items-center justify-center gap-1.5 rounded-md border py-1.5 text-[11px] font-semibold transition {{ $isPassword ? 'border-[#005A9E]/30 bg-[#EFF6FC] text-[#005A9E]' : 'border-[#E1DFDD] bg-white text-[#252423] hover:bg-[#F3F2F1]' }}"
                >
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <span>Ubah Password</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-md border border-[#E1DFDD] bg-white py-1.5 text-[11px] font-semibold text-[#252423] transition hover:bg-[#F3F2F1]"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline stroke-linecap="round" stroke-linejoin="round" points="16 17 21 12 16 7" />
                            <line stroke-linecap="round" stroke-linejoin="round" x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Analytical Canvas (Independently Scrollable) --}}
        <div class="admin-shell flex h-screen min-w-0 flex-1 flex-col overflow-hidden">
            {{-- Mobile Top Bar --}}
            <header class="no-print flex h-13 shrink-0 items-center justify-between border-b border-[#E1DFDD] bg-white px-4 lg:hidden">
                <button
                    type="button"
                    onclick="window.toggleSidebar()"
                    class="inline-flex items-center gap-1.5 rounded-md border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs font-semibold text-[#252423] hover:bg-[#F3F2F1]"
                    aria-label="Buka menu navigasi"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M9 3v18" />
                    </svg>
                    <span>Menu</span>
                </button>
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/cpm-logo.png') }}" alt="Logo CPM" class="h-5 w-5 object-contain">
                    <span class="text-xs font-bold text-[#252423]">CPM IT Feedback</span>
                </div>
                <span class="w-12"></span>
            </header>

            <main class="min-h-0 flex-1 overflow-y-auto p-4 lg:p-5">
                @if (session('success'))
                    <div class="no-print mb-3 rounded-sm border border-[#107C10]/30 bg-[#F3FAF3] px-3.5 py-2 text-xs font-medium text-[#107C10]">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="no-print mb-3 rounded-sm border border-[#E66C37] bg-[#FFF8F5] px-3.5 py-2 text-xs font-medium text-[#A4262C]">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="no-print mb-3 rounded-sm border border-[#E66C37] bg-[#FFF8F5] px-3.5 py-2 text-xs text-[#A4262C]">
                        <p class="font-semibold">Terjadi kesalahan validasi:</p>
                        <ul class="mt-1 list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        window.closeMobileSidebar = function () {
            document.documentElement.classList.remove('mobile-sidebar-open');
        };

        window.toggleSidebar = function () {
            if (window.innerWidth < 1024) {
                document.documentElement.classList.toggle('mobile-sidebar-open');
                return;
            }

            const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            localStorage.setItem('ite_sidebar_collapsed', collapsed ? '1' : '0');
            setTimeout(() => window.dispatchEvent(new Event('resize')), 240);
        };

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                window.closeMobileSidebar();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                window.closeMobileSidebar();
            }
        });
    </script>
</body>
</html>
