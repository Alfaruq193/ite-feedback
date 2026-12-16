@extends('layouts.admin')

@section('title', 'Ubah Password — IT Feedback Analytics')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-lg font-bold tracking-tight text-[#252423]">Ubah Password Akun</h1>
        <p class="text-xs text-[#605E5C]">
            Perbarui kata sandi akun administrator untuk menjaga keamanan akses panel analitik.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        {{-- Change Password Form Card --}}
        <section class="rounded-sm border border-[#E1DFDD] bg-white p-5 lg:col-span-7">
            <div class="border-b border-[#F3F2F1] pb-3">
                <h2 class="text-xs font-bold tracking-wide text-[#252423] uppercase">Formulir Perubahan Password</h2>
                <p class="mt-0.5 text-[11px] text-[#605E5C]">
                    Masukkan password saat ini terlebih dahulu untuk verifikasi sebelum menyimpan password baru.
                </p>
            </div>

            <form
                method="POST"
                action="{{ route('admin.password.update') }}"
                x-data="{ showCurrent: false, showNew: false, showConfirm: false, submitting: false }"
                @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                class="mt-4 space-y-4"
            >
                @csrf
                @method('PUT')

                {{-- Current Password --}}
                <div>
                    <label for="current_password" class="block text-xs font-semibold text-[#252423]">
                        Password Saat Ini <span class="text-[#A4262C]">*</span>
                    </label>
                    <div class="relative mt-1">
                        <input
                            id="current_password"
                            name="current_password"
                            :type="showCurrent ? 'text' : 'password'"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan password saat ini"
                            class="block w-full rounded-sm border bg-white py-2 pr-10 pl-3 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none {{ $errors->has('current_password') ? 'border-[#D13438]' : 'border-[#E1DFDD]' }}"
                        >
                        <button
                            type="button"
                            @click="showCurrent = !showCurrent"
                            class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3 text-[#605E5C] hover:text-[#252423]"
                            :aria-label="showCurrent ? 'Sembunyikan password saat ini' : 'Tampilkan password saat ini'"
                        >
                            <svg x-show="!showCurrent" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg x-show="showCurrent" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-1 text-[11px] font-medium text-[#A4262C]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- New Password --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-[#252423]">
                        Password Baru <span class="text-[#A4262C]">*</span>
                    </label>
                    <div class="relative mt-1">
                        <input
                            id="password"
                            name="password"
                            :type="showNew ? 'text' : 'password'"
                            autocomplete="new-password"
                            minlength="8"
                            required
                            placeholder="Minimal 8 karakter"
                            class="block w-full rounded-sm border bg-white py-2 pr-10 pl-3 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none {{ $errors->has('password') ? 'border-[#D13438]' : 'border-[#E1DFDD]' }}"
                        >
                        <button
                            type="button"
                            @click="showNew = !showNew"
                            class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3 text-[#605E5C] hover:text-[#252423]"
                            :aria-label="showNew ? 'Sembunyikan password baru' : 'Tampilkan password baru'"
                        >
                            <svg x-show="!showNew" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg x-show="showNew" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-[11px] font-medium text-[#A4262C]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm New Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-[#252423]">
                        Konfirmasi Password Baru <span class="text-[#A4262C]">*</span>
                    </label>
                    <div class="relative mt-1">
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            :type="showConfirm ? 'text' : 'password'"
                            autocomplete="new-password"
                            minlength="8"
                            required
                            placeholder="Ulangi password baru"
                            class="block w-full rounded-sm border bg-white py-2 pr-10 pl-3 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none {{ $errors->has('password_confirmation') ? 'border-[#D13438]' : 'border-[#E1DFDD]' }}"
                        >
                        <button
                            type="button"
                            @click="showConfirm = !showConfirm"
                            class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3 text-[#605E5C] hover:text-[#252423]"
                            :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password'"
                        >
                            <svg x-show="!showConfirm" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg x-show="showConfirm" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="mt-1 text-[11px] font-medium text-[#A4262C]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-[#F3F2F1] pt-4">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="rounded-sm border border-[#E1DFDD] bg-white px-3.5 py-2 text-xs font-medium text-[#252423] hover:bg-[#F3F2F1]"
                    >
                        Kembali
                    </a>
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-sm bg-[#1B2A4A] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#12239E] disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Password Baru'"></span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Account Info & Security Guidelines Card --}}
        <section class="space-y-4 rounded-sm border border-[#E1DFDD] bg-white p-5 lg:col-span-5">
            <div class="border-b border-[#F3F2F1] pb-3">
                <h2 class="text-xs font-bold tracking-wide text-[#252423] uppercase">Informasi Akun</h2>
            </div>

            <dl class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-[#605E5C]">Nama Akun</dt>
                    <dd class="font-semibold text-[#252423]">{{ $user->name }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-[#605E5C]">Email Login</dt>
                    <dd class="font-mono text-[11.5px] font-medium text-[#252423]">{{ $user->email }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-[#605E5C]">Terakhir Diperbarui</dt>
                    <dd class="font-medium text-[#252423] tabular-nums">{{ $user->updated_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                </div>
            </dl>

            <div class="rounded-sm border border-[#E1DFDD] bg-[#F8F9FA] p-3.5">
                <h3 class="text-[11px] font-bold tracking-wide text-[#252423] uppercase">Panduan Keamanan Password</h3>
                <ul class="mt-2 list-disc space-y-1.5 pl-4 text-[11.5px] leading-relaxed text-[#605E5C]">
                    <li>Gunakan minimal <strong>8 karakter</strong> untuk password baru.</li>
                    <li>Password baru harus berbeda dari password saat ini.</li>
                    <li>Kombinasikan huruf besar, huruf kecil, angka, dan simbol agar sulit ditebak.</li>
                    <li>Setelah diperbarui, gunakan password baru saat login berikutnya.</li>
                </ul>
            </div>
        </section>
    </div>
</div>
@endsection
