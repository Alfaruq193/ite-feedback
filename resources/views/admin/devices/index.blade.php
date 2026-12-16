@extends('layouts.admin')

@section('title', 'Kategori Device — IT Feedback Analytics')

@section('content')
<div
    x-data="{
        editModalOpen: false,
        editTarget: { action: '', name: '', is_other: false },
        openEdit(payload) {
            this.editTarget = payload;
            this.editModalOpen = true;
        }
    }"
    class="space-y-4"
>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-lg font-bold tracking-tight text-[#252423]">Kategori Device</h1>
            <p class="text-xs text-[#605E5C]">
                Kelola daftar tipe device yang muncul di dropdown form QR dan tersinkron dengan daftar Kategori Issue.
            </p>
        </div>

        <a
            href="{{ route('admin.categories.index') }}"
            class="inline-flex items-center rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-semibold text-[#005A9E] hover:bg-[#EFF6FC]"
        >
            Kelola Kategori Issue &rarr;
        </a>
    </div>

    {{-- Create New Device Category Form --}}
    <section class="rounded-sm border border-[#E1DFDD] bg-white p-4">
        <h2 class="text-xs font-bold text-[#252423] uppercase">Tambah Kategori Device Baru</h2>
        <form method="POST" action="{{ route('admin.devices.store') }}" class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end">
            @csrf

            <div class="flex-1">
                <label for="new_device_name" class="block text-[11px] font-semibold text-[#605E5C]">Nama Tipe Device</label>
                <input
                    id="new_device_name"
                    name="name"
                    type="text"
                    required
                    maxlength="50"
                    value="{{ old('name') }}"
                    placeholder="Contoh: CCTV, Projector, Scanner Barcode, Radio HT"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="rounded-sm bg-[#1B2A4A] px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
            >
                + Tambah Device
            </button>
        </form>
    </section>

    {{-- Device Categories Table --}}
    <section class="rounded-sm border border-[#E1DFDD] bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-left text-[12.5px]">
                <thead>
                    <tr class="border-b-2 border-[#E1DFDD] bg-[#F8F9FA] text-[11px] font-semibold text-[#605E5C] uppercase">
                        <th class="px-3 py-2">Nama Tipe Device</th>
                        <th class="px-3 py-2">Tipe</th>
                        <th class="px-3 py-2 text-right">Issue Terkait</th>
                        <th class="px-3 py-2 text-right">Total Feedback</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E1DFDD]">
                    @forelse ($devices as $device)
                        <tr class="odd:bg-white even:bg-[#FAF9F8] hover:bg-[#EFF6FC]/60">
                            <td class="px-3 py-2 font-semibold text-[#252423]">{{ $device->name }}</td>
                            <td class="px-3 py-2">
                                @if ($device->is_other)
                                    <span class="inline-flex items-center gap-1.5 font-medium text-[#E66C37]">
                                        <span class="text-[10px]">&#9679;</span> Sistem (Lainnya)
                                    </span>
                                @else
                                    <span class="text-[#605E5C]">Standar</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-right font-mono text-xs tabular-nums">
                                @if ($device->is_other)
                                    <span class="text-[#605E5C]">Opsi Lainnya</span>
                                @else
                                    <a
                                        href="{{ route('admin.categories.index', ['device_category_id' => $device->id]) }}"
                                        class="font-semibold text-[#005A9E] hover:underline"
                                    >
                                        {{ $device->problem_categories_count }} issue
                                    </a>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-right font-mono text-xs text-[#605E5C] tabular-nums">
                                {{ $device->feedbacks_count }}
                            </td>
                            <td class="px-3 py-2 text-right whitespace-nowrap">
                                @php
                                    $editDevicePayload = [
                                        'action' => route('admin.devices.update', $device),
                                        'name' => $device->name,
                                        'is_other' => (bool) $device->is_other,
                                    ];
                                @endphp
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        x-on:click="openEdit({{ \Illuminate\Support\Js::from($editDevicePayload) }})"
                                        class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1 text-[11px] font-medium text-[#252423] hover:bg-[#F3F2F1]"
                                    >
                                        Edit
                                    </button>

                                    @if (! $device->is_other)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.devices.destroy', $device) }}"
                                            onsubmit="return confirm('Hapus kategori device ini?')"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1 text-[11px] font-medium text-[#A4262C] hover:border-[#D13438] hover:bg-[#FDF3F4]"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="px-2 text-[11px] text-[#A19F9D]">Terkunci</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-6 text-center text-xs text-[#605E5C]">
                                Belum ada kategori device.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Edit Device Modal --}}
    <div
        x-show="editModalOpen"
        x-cloak
        @keydown.escape.window="editModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            @click.outside="editModalOpen = false"
            class="w-full max-w-sm rounded-sm border border-[#E1DFDD] bg-white"
        >
            <div class="flex items-center justify-between border-b border-[#E1DFDD] bg-[#F8F9FA] px-4 py-3">
                <h3 class="text-sm font-bold text-[#252423]">Edit Kategori Device</h3>
                <button type="button" @click="editModalOpen = false" class="text-lg text-[#605E5C]">&times;</button>
            </div>

            <form method="POST" :action="editTarget.action" class="space-y-4 p-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_device_name" class="block text-xs font-semibold text-[#252423]">Nama Tipe Device</label>
                    <input
                        id="edit_device_name"
                        name="name"
                        type="text"
                        required
                        maxlength="50"
                        x-model="editTarget.name"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                    <p class="mt-1 text-[11px] text-[#605E5C]">
                        Mengubah nama device akan otomatis memperbarui data feedback historis yang menggunakan device ini.
                    </p>
                </div>

                <div class="flex justify-end gap-2 border-t border-[#E1DFDD] pt-3">
                    <button
                        type="button"
                        @click="editModalOpen = false"
                        class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#252423]"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-sm bg-[#1B2A4A] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
