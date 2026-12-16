<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CPM IT Feedback — PT. Citra Palu Minerals')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-screen flex-col overflow-x-hidden bg-[#F6F5F1] px-4 text-[#1C1917] antialiased sm:px-6">
    {{-- Warm Radial-Masked Gold Grid Background --}}
    <div
        class="pointer-events-none fixed inset-0 opacity-80"
        aria-hidden="true"
        style="
            background-image: linear-gradient(to right, rgba(158, 112, 27, 0.16) 1px, transparent 1px), linear-gradient(to bottom, rgba(158, 112, 27, 0.16) 1px, transparent 1px);
            background-size: 32px 32px;
            -webkit-mask-image: radial-gradient(ellipse at center, black 24%, transparent 88%);
            mask-image: radial-gradient(ellipse at center, black 24%, transparent 88%);
        "
    ></div>

    {{-- Faint Concentric Gold Rings --}}
    <div class="pointer-events-none fixed top-28 -left-36 h-96 w-96 rounded-full border border-[#C5922E]/10" aria-hidden="true"></div>
    <div class="pointer-events-none fixed top-40 -left-24 h-72 w-72 rounded-full border border-[#C5922E]/10" aria-hidden="true"></div>
    <div class="pointer-events-none fixed -right-44 -bottom-32 h-[34rem] w-[34rem] rounded-full border border-[#C5922E]/10" aria-hidden="true"></div>

    {{-- Compact Top Brand Header --}}
    <header class="relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between py-2.5 sm:py-3.5">
        <div class="flex min-w-0 items-center gap-2.5">
            <img
                src="{{ asset('images/cpm-logo.png') }}"
                alt="Logo CPM"
                class="h-8 w-8 shrink-0 rounded-xl border border-[#9E701B]/20 bg-white object-contain p-1 shadow-sm"
            >
            <span class="min-w-0">
                <span class="block text-[7.5px] font-semibold tracking-[0.1em] text-[#9E701B] uppercase whitespace-nowrap">
                    PT. CITRA PALU MINERALS
                </span>
                <span class="block text-xs leading-tight font-bold tracking-tight text-[#1C1917] whitespace-nowrap">
                    CPM IT Feedback
                </span>
            </span>
        </div>

        <div class="flex items-center gap-3 text-xs">
            <span class="hidden items-center gap-1.5 text-stone-500 sm:flex">
                <svg viewBox="0 0 24 24" fill="none" class="h-3.5 w-3.5" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
                    <path
                        d="M3.5 12h17M12 3c2.2 2.4 3.2 5.4 3.2 9s-1 6.6-3.2 9c-2.2-2.4-3.2-5.4-3.2-9S9.8 5.4 12 3Z"
                        stroke="currentColor"
                        stroke-width="1.5"
                    />
                </svg>
                Indonesia
            </span>
            <span class="hidden h-4 w-px bg-stone-300 sm:block"></span>
            <span class="font-medium text-stone-600">Layanan IT</span>
        </div>
    </header>

    {{-- Centered Zero-Scroll Stage with Floating Side & Behind-Bottom Ornaments --}}
    <main class="relative z-10 flex flex-1 flex-col items-center justify-center py-2">
        <div class="relative w-full max-w-[496px]">
            {{-- Left Tilted Floating Mini Card Ornament --}}
            <div class="pointer-events-none absolute top-14 -left-[116px] hidden w-[100px] -rotate-6 rounded-2xl border border-stone-200/80 bg-white/85 p-2.5 shadow-sm lg:block" aria-hidden="true">
                <div class="flex items-center justify-between">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#C5922E]"></span>
                    <span class="h-1 w-7 rounded-full bg-stone-200"></span>
                </div>
                <div class="mt-3 text-[9.5px] text-stone-500">Estimasi isi</div>
                <div class="mt-0.5 text-base font-semibold text-[#1C1917]">&lt; 1 mnt</div>
                <div class="mt-2.5 h-1.5 rounded-full bg-[#F5E8C7]">
                    <div class="h-1.5 w-3/4 rounded-full bg-[#C5922E]"></div>
                </div>
            </div>

            {{-- Right Tilted Floating Bar Chart Ornament --}}
            <div class="pointer-events-none absolute -right-[116px] bottom-14 hidden w-[100px] rotate-6 rounded-2xl border border-stone-200/80 bg-white/85 p-2.5 shadow-sm lg:block" aria-hidden="true">
                <div class="flex h-10 items-end gap-1.5">
                    <span class="h-4 flex-1 rounded-t bg-[#EAD8AF]"></span>
                    <span class="h-7 flex-1 rounded-t bg-[#C5922E]"></span>
                    <span class="h-5 flex-1 rounded-t bg-[#EAD8AF]"></span>
                    <span class="h-9 flex-1 rounded-t bg-[#9E701B]"></span>
                </div>
                <div class="mt-2.5 h-1.5 w-12 rounded-full bg-stone-200"></div>
            </div>

            {{-- Main Content Card --}}
            @yield('content')
        </div>

        {{-- Bottom Vector Line-Art Ornament (Absolute Behind Card Bottom — Zero Extra Scroll Height) --}}
        <div class="pointer-events-none absolute -bottom-6 left-1/2 z-0 hidden w-[370px] -translate-x-1/2 opacity-80 sm:block" aria-hidden="true">
            <svg viewBox="0 0 360 230" fill="none" class="h-auto w-full">
                <path
                    d="M18 172c27-25 47 17 75-4 16-12 22-28 42-22"
                    stroke="#B8A98B"
                    stroke-width="1.5"
                    stroke-linecap="round"
                />
                <path
                    d="M256 42c13 18 25-11 39 5 9 10-1 25 16 30"
                    stroke="#B8A98B"
                    stroke-width="1.5"
                    stroke-linecap="round"
                />
                <circle cx="64" cy="57" r="4" fill="#C5922E" />
                <circle cx="303" cy="156" r="3" fill="#C5922E" />
                <circle cx="90" cy="202" r="3" fill="#B8A98B" />
                <rect x="25" y="92" width="72" height="54" rx="4" fill="#FBF5E6" stroke="#B8A98B" stroke-width="1.5" />
                <path d="M40 108h42M40 119h31" stroke="#B8A98B" stroke-width="1.5" stroke-linecap="round" />
                <path
                    d="m97 110 13 10v16l-13-10v-16Z"
                    fill="#F4E8CB"
                    stroke="#B8A98B"
                    stroke-width="1.3"
                    stroke-linejoin="round"
                />
                <rect x="236" y="112" width="91" height="69" rx="9" fill="#FBF5E6" stroke="#B8A98B" stroke-width="1.5" />
                <rect x="250" y="124" width="63" height="39" rx="4" fill="white" stroke="#D8C9A8" stroke-width="1.3" />
                <path
                    d="M245 169h73l-8 7h-57l-8-7Z"
                    fill="#EAD8AF"
                    stroke="#B8A98B"
                    stroke-width="1.3"
                    stroke-linejoin="round"
                />
                <path
                    d="M263 151v-10l9-6 9 5v11m-18-10 9 5 9-5m-9 5v10"
                    stroke="#C5922E"
                    stroke-width="1.3"
                    stroke-linejoin="round"
                />
                <rect x="124" y="186" width="42" height="28" rx="5" fill="#E7BD69" />
                <circle cx="136" cy="197" r="2" fill="#1C1917" />
                <circle cx="148" cy="197" r="2" fill="#1C1917" />
                <circle cx="160" cy="197" r="2" fill="#1C1917" />
                <circle cx="136" cy="205" r="2" fill="#1C1917" />
                <circle cx="148" cy="205" r="2" fill="#1C1917" />
                <circle cx="160" cy="205" r="2" fill="#1C1917" />
            </svg>
        </div>
    </main>

    {{-- Compact Footer --}}
    <footer class="relative z-10 mx-auto w-full max-w-7xl py-2 text-center text-[10.5px] text-stone-400">
        &copy; {{ date('Y') }} CPM IT Feedback <span class="mx-1">&middot;</span> Sistem Evaluasi Layanan IT
    </footer>
</body>
</html>
