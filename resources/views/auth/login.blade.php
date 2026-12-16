<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — IT Feedback Analytics</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F3F2F1] px-4 text-[#252423] antialiased">
    <div class="w-full max-w-sm rounded-sm border border-[#E1DFDD] bg-white">
        <div class="border-b border-[#E1DFDD] bg-[#1B2A4A] px-6 py-4 text-white">
            <p class="text-[11px] font-semibold tracking-widest text-white/75 uppercase">IT Support Analytics</p>
            <h1 class="mt-1 text-lg font-bold">Login Admin IT</h1>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4 p-6">
            @csrf

            @if ($errors->any())
                <div class="rounded-sm border border-[#E66C37] bg-[#FFF8F5] px-3 py-2 text-xs text-[#A4262C]">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-semibold text-[#252423]">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin@company.local"
                    class="mt-1.5 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-sm text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#252423]">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    placeholder="••••••••"
                    class="mt-1.5 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-sm text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
            </div>

            <label class="flex items-center gap-2 text-xs text-[#605E5C]">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="rounded-sm border-[#E1DFDD] text-[#005A9E] focus:ring-0"
                >
                <span>Ingat sesi login saya</span>
            </label>

            <button
                type="submit"
                class="w-full rounded-sm bg-[#1B2A4A] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#12239E]"
            >
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>
