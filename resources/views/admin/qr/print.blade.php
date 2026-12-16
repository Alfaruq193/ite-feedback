<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak QR Code — Feedback Layanan IT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F3F2F1] p-6 text-[#252423] antialiased">
    <div class="no-print mx-auto mb-4 flex max-w-lg items-center justify-between">
        <a
            href="{{ route('admin.qr.index') }}"
            class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#252423] hover:bg-[#F8F9FA]"
        >
            &larr; Kembali ke Manajemen QR
        </a>
        <button
            type="button"
            onclick="window.print()"
            class="rounded-sm bg-[#1B2A4A] px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
        >
            Cetak Sekarang
        </button>
    </div>

    <div class="mx-auto max-w-lg rounded-sm border-2 border-[#1B2A4A] bg-white p-8 text-center">
        <p class="text-xs font-bold tracking-[0.18em] text-[#005A9E] uppercase">IT SUPPORT &bull; LAYANAN PERBAIKAN</p>
        <h1 class="mt-2 text-2xl font-bold text-[#1B2A4A]">Feedback Pasca-Perbaikan IT</h1>
        <p class="mt-2 text-sm text-[#605E5C]">
            Pindai kode QR di bawah ini menggunakan kamera HP Anda untuk memberikan penilaian layanan perbaikan IT (estimasi &lt; 1 menit).
        </p>

        <div class="my-6 inline-block rounded-sm border border-[#E1DFDD] p-4">
            <img
                src="{{ $qrSvgDataUri }}"
                alt="QR Code Feedback Layanan IT"
                class="h-72 w-72"
            >
        </div>

        <p class="text-xs font-semibold text-[#252423]">Terima kasih atas partisipasi Anda!</p>
        <p class="mt-2 break-all font-mono text-[11px] text-[#605E5C]">{{ $feedbackUrl }}</p>
        <p class="mt-4 border-t border-[#E1DFDD] pt-3 text-[11px] text-[#A19F9D]">
            Token Aktif #{{ $activeToken->id }} &bull; Diterbitkan {{ $activeToken->created_at?->format('d/m/Y H:i') }} WIB
        </p>
    </div>
</body>
</html>
