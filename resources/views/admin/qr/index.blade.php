@extends('layouts.admin')

@section('title', 'Manajemen QR Code — IT Feedback Analytics')

@section('content')
<div x-data="{ rotateModalOpen: false, copied: false }" class="space-y-4">
    <div>
        <h1 class="text-lg font-bold tracking-tight text-[#252423]">Manajemen QR Code</h1>
        <p class="text-xs text-[#605E5C]">
            Hanya 1 kode QR aktif pada satu waktu (dijamin oleh constraint PostgreSQL). Satu QR dapat dipindai banyak karyawan secara bersamaan.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        {{-- Active QR Card --}}
        <section class="rounded-sm border border-[#E1DFDD] bg-white p-5 lg:col-span-5">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#107C10]">
                    <span class="text-[10px]">&#9679;</span> QR Aktif Saat Ini
                </span>
                <span class="font-mono text-xs text-[#605E5C] tabular-nums">Token #{{ $activeToken->id }}</span>
            </div>

            <div class="my-4 flex justify-center rounded-sm border border-[#E1DFDD] bg-white p-4">
                <img
                    src="{{ $qrSvgDataUri }}"
                    alt="QR Code Feedback Layanan IT"
                    class="h-56 w-56"
                >
            </div>

            <div class="space-y-2 text-xs">
                <div>
                    <p class="text-[11px] font-semibold text-[#605E5C]">URL Form Feedback</p>
                    <div class="mt-1 flex gap-1.5">
                        <input
                            type="text"
                            readonly
                            value="{{ $feedbackUrl }}"
                            class="block w-full rounded-sm border border-[#E1DFDD] bg-[#F8F9FA] px-2.5 py-1.5 font-mono text-[11px] text-[#252423]"
                        >
                        <button
                            type="button"
                            @click="navigator.clipboard.writeText(@js($feedbackUrl)); copied = true; setTimeout(() => copied = false, 2000)"
                            class="shrink-0 rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-[11px] font-semibold text-[#252423] hover:bg-[#F3F2F1]"
                            x-text="copied ? 'Tersalin' : 'Salin'"
                        ></button>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 border-t border-[#F3F2F1] pt-3">
                    <div>
                        <p class="text-[11px] text-[#605E5C]">Dibuat Oleh</p>
                        <p class="mt-0.5 font-semibold text-[#252423]">{{ $activeToken->created_by }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#605E5C]">Tanggal Dibuat</p>
                        <p class="mt-0.5 font-semibold text-[#252423] tabular-nums">{{ $activeToken->created_at?->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#605E5C]">Total Submit</p>
                        <p class="mt-0.5 font-bold text-[#118DFF] tabular-nums">{{ number_format($activeToken->feedbacks_count) }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-[#E1DFDD] pt-4">
                <a
                    href="{{ route('admin.qr.print') }}"
                    target="_blank"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-center text-xs font-semibold text-[#252423] hover:bg-[#F3F2F1]"
                >
                    Cetak / Print QR
                </a>
                <a
                    href="{{ $feedbackUrl }}"
                    target="_blank"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-center text-xs font-semibold text-[#005A9E] hover:bg-[#EFF6FC]"
                >
                    Buka Form QR
                </a>
                <a
                    href="{{ route('admin.qr.download', ['format' => 'svg']) }}"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-center text-xs font-medium text-[#252423] hover:bg-[#F3F2F1]"
                >
                    Download SVG
                </a>
                <a
                    href="{{ route('admin.qr.download', ['format' => 'png']) }}"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-center text-xs font-medium text-[#252423] hover:bg-[#F3F2F1]"
                >
                    Download PNG
                </a>
            </div>

            <div class="mt-3">
                <button
                    type="button"
                    @click="rotateModalOpen = true"
                    class="w-full rounded-sm bg-[#E66C37] px-3 py-2 text-xs font-semibold text-white hover:bg-[#C95826]"
                >
                    Generate QR Baru (Reset Token)
                </button>
            </div>
        </section>

        {{-- Revoked Tokens Audit Table --}}
        <section class="rounded-sm border border-[#E1DFDD] bg-white lg:col-span-7">
            <div class="border-b border-[#E1DFDD] px-4 py-3">
                <h2 class="text-sm font-bold text-[#252423]">Riwayat Kode QR Nonaktif</h2>
                <p class="text-[11px] text-[#605E5C]">Token lama yang telah dirotasi tidak dapat digunakan kembali untuk mengisi feedback.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-left text-[12.5px]">
                    <thead>
                        <tr class="border-b-2 border-[#E1DFDD] bg-[#F8F9FA] text-[11px] font-semibold text-[#605E5C] uppercase">
                            <th class="px-3 py-2">ID</th>
                            <th class="px-3 py-2">Token (Ringkas)</th>
                            <th class="px-3 py-2">Dibuat Oleh</th>
                            <th class="px-3 py-2">Tanggal Dibuat</th>
                            <th class="px-3 py-2">Dinonaktifkan</th>
                            <th class="px-3 py-2 text-right">Submit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1DFDD]">
                        @forelse ($revokedTokens as $revoked)
                            <tr class="odd:bg-white even:bg-[#FAF9F8]">
                                <td class="px-3 py-2 font-mono text-xs text-[#605E5C] tabular-nums">#{{ $revoked->id }}</td>
                                <td class="px-3 py-2 font-mono text-xs text-[#252423]">{{ \Illuminate\Support\Str::limit($revoked->token, 14, '...') }}</td>
                                <td class="px-3 py-2 text-[#252423]">{{ $revoked->created_by }}</td>
                                <td class="px-3 py-2 whitespace-nowrap text-[#605E5C] tabular-nums">{{ $revoked->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-3 py-2 whitespace-nowrap text-[#605E5C] tabular-nums">{{ $revoked->revoked_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-3 py-2 text-right font-mono text-xs text-[#252423] tabular-nums">{{ $revoked->feedbacks_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-8 text-center text-xs text-[#605E5C]">
                                    Belum ada riwayat rotasi QR code.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Confirmation Modal for QR Rotation --}}
    <div
        x-show="rotateModalOpen"
        x-cloak
        @keydown.escape.window="rotateModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            @click.outside="rotateModalOpen = false"
            class="w-full max-w-md rounded-sm border border-[#E1DFDD] bg-white"
        >
            <div class="border-b border-[#E1DFDD] bg-[#FFF8F5] px-4 py-3">
                <h3 class="text-sm font-bold text-[#A4262C]">Konfirmasi Generate QR Baru</h3>
            </div>

            <div class="p-4 text-xs leading-relaxed text-[#252423]">
                <p>
                    Tindakan ini akan <strong>langsung menonaktifkan kode QR aktif saat ini</strong> dan menerbitkan kode QR baru.
                </p>
                <p class="mt-2 text-[#605E5C]">
                    Semua cetakan atau tangkapan layar QR lama akan segera menampilkan pesan kedaluwarsa saat dipindai. Data feedback sebelumnya tetap aman tersimpan.
                </p>
            </div>

            <div class="flex justify-end gap-2 border-t border-[#E1DFDD] px-4 py-3">
                <button
                    type="button"
                    @click="rotateModalOpen = false"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#252423]"
                >
                    Batal
                </button>
                <form method="POST" action="{{ route('admin.qr.rotate') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-sm bg-[#E66C37] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#C95826]"
                    >
                        Ya, Generate QR Baru
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
