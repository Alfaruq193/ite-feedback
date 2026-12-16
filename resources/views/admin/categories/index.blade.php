@extends('layouts.admin')

@section('title', 'Kategori Issue — IT Feedback Analytics')

@section('content')
<div
    x-data="{
        editModalOpen: false,
        editTarget: { action: '', group_name: '', symptom_label: '', is_self_solvable: false, is_other: false, device_category_ids: [] },
        openEdit(payload) {
            this.editTarget = {
                ...payload,
                device_category_ids: (payload.device_category_ids || []).map(String),
            };
            this.editModalOpen = true;
        }
    }"
    class="space-y-4"
>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-lg font-bold tracking-tight text-[#252423]">Kategori Issue</h1>
            <p class="text-xs text-[#605E5C]">
                Kelola daftar gejala baku, penanda self-solving, dan sinkronisasi tipe device pada form QR karyawan.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-wrap items-center gap-2">
            <select
                name="device_category_id"
                onchange="this.form.submit()"
                class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
            >
                <option value="">Semua Tipe Device</option>
                @foreach ($deviceCategories as $device)
                    <option value="{{ $device->id }}" @selected($selectedDeviceId === $device->id)>{{ $device->name }}</option>
                @endforeach
            </select>

            <select
                name="group_name"
                onchange="this.form.submit()"
                class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
            >
                <option value="">Semua Grup</option>
                @foreach ($groups as $group)
                    <option value="{{ $group }}" @selected($selectedGroup === $group)>{{ $group }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Create New Category Form --}}
    <section class="rounded-sm border border-[#E1DFDD] bg-white p-4">
        <h2 class="text-xs font-bold text-[#252423] uppercase">Tambah Kategori Issue Baru</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-3 space-y-3">
            @csrf

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <div class="sm:col-span-3">
                    <label for="new_group_name" class="block text-[11px] font-semibold text-[#605E5C]">Grup Kategori</label>
                    <input
                        id="new_group_name"
                        name="group_name"
                        type="text"
                        list="category-groups-list"
                        required
                        maxlength="50"
                        value="{{ old('group_name') }}"
                        placeholder="Contoh: Jaringan"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                    <datalist id="category-groups-list">
                        @foreach ($standardGroups as $group)
                            <option value="{{ $group }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div class="sm:col-span-5">
                    <label for="new_symptom_label" class="block text-[11px] font-semibold text-[#605E5C]">Label Gejala (Ramah User)</label>
                    <input
                        id="new_symptom_label"
                        name="symptom_label"
                        type="text"
                        required
                        maxlength="150"
                        value="{{ old('symptom_label') }}"
                        placeholder="Contoh: WiFi Putus / Tidak Bisa Connect"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                </div>

                <div class="flex items-end sm:col-span-2">
                    <label class="flex items-center gap-2 py-1.5 text-xs text-[#252423]">
                        <input
                            type="checkbox"
                            name="is_self_solvable"
                            value="1"
                            @checked(old('is_self_solvable'))
                            class="rounded-sm border-[#E1DFDD] text-[#005A9E] focus:ring-0"
                        >
                        <span>Self-Solvable</span>
                    </label>
                </div>

                <div class="flex items-end sm:col-span-2">
                    <button
                        type="submit"
                        class="w-full rounded-sm bg-[#1B2A4A] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                    >
                        + Tambah
                    </button>
                </div>
            </div>

            <div class="border-t border-[#F3F2F1] pt-2.5">
                <p class="text-[11px] font-semibold text-[#605E5C]">
                    Tipe Device Terkait <span class="font-normal">(pilih device agar issue muncul saat device dipilih; kosongkan jika berlaku untuk semua device)</span>
                </p>
                <div class="mt-2 flex flex-wrap gap-2">
                    @php
                        $oldDeviceIds = collect(old('device_category_ids', []))->map(static fn ($id): string => (string) $id)->all();
                    @endphp
                    @foreach ($deviceCategories as $device)
                        <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-sm border border-[#E1DFDD] bg-[#FAF9F8] px-2.5 py-1 text-xs text-[#252423] hover:bg-[#EFF6FC]">
                            <input
                                type="checkbox"
                                name="device_category_ids[]"
                                value="{{ $device->id }}"
                                @checked(in_array((string) $device->id, $oldDeviceIds, true))
                                class="rounded-sm border-[#E1DFDD] text-[#005A9E] focus:ring-0"
                            >
                            <span>{{ $device->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </form>
    </section>

    {{-- Categories Table --}}
    <section class="rounded-sm border border-[#E1DFDD] bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-left text-[12.5px]">
                <thead>
                    <tr class="border-b-2 border-[#E1DFDD] bg-[#F8F9FA] text-[11px] font-semibold text-[#605E5C] uppercase">
                        <th class="px-3 py-2">Grup</th>
                        <th class="px-3 py-2">Label Gejala</th>
                        <th class="px-3 py-2">Tipe Device</th>
                        <th class="px-3 py-2">Self-Solvable</th>
                        <th class="px-3 py-2">Tipe</th>
                        <th class="px-3 py-2 text-right">Dipakai</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E1DFDD]">
                    @forelse ($categories as $category)
                        <tr class="odd:bg-white even:bg-[#FAF9F8] hover:bg-[#EFF6FC]/60">
                            <td class="px-3 py-2 font-semibold text-[#252423]">{{ $category->group_name }}</td>
                            <td class="px-3 py-2 text-[#252423]">{{ $category->symptom_label }}</td>
                            <td class="px-3 py-2">
                                @if ($category->is_other)
                                    <span class="text-[11px] font-medium text-[#E66C37]">Semua Device (Opsi Lainnya)</span>
                                @elseif ($category->deviceCategories->isEmpty())
                                    <span class="text-[11px] text-[#605E5C]">Semua Device</span>
                                @else
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($category->deviceCategories as $linkedDevice)
                                            <span class="rounded-xs border border-[#E1DFDD] bg-white px-1.5 py-0.5 text-[11px] text-[#252423]">
                                                {{ $linkedDevice->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                @if ($category->is_self_solvable)
                                    <span class="inline-flex items-center gap-1.5 font-medium text-[#118DFF]">
                                        <span class="text-[10px]">&#9679;</span> Ya
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-[#605E5C]">
                                        <span class="text-[10px] text-[#B3B0AD]">&#9679;</span> Tidak
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                @if ($category->is_other)
                                    <span class="inline-flex items-center gap-1.5 font-medium text-[#E66C37]">
                                        <span class="text-[10px]">&#9679;</span> Sistem (Lainnya)
                                    </span>
                                @else
                                    <span class="text-[#605E5C]">Standar</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-right font-mono text-xs text-[#605E5C] tabular-nums">
                                {{ $category->feedbacks_count + $category->verified_feedbacks_count }}
                            </td>
                            <td class="px-3 py-2 text-right whitespace-nowrap">
                                @php
                                    $editCategoryPayload = [
                                        'action' => route('admin.categories.update', $category),
                                        'group_name' => $category->group_name,
                                        'symptom_label' => $category->symptom_label,
                                        'is_self_solvable' => (bool) $category->is_self_solvable,
                                        'is_other' => (bool) $category->is_other,
                                        'device_category_ids' => $category->deviceCategories->pluck('id')->values()->all(),
                                    ];
                                @endphp
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        x-on:click="openEdit({{ \Illuminate\Support\Js::from($editCategoryPayload) }})"
                                        class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1 text-[11px] font-medium text-[#252423] hover:bg-[#F3F2F1]"
                                    >
                                        Edit
                                    </button>

                                    @if (! $category->is_other)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.categories.destroy', $category) }}"
                                            onsubmit="return confirm('Hapus kategori ini?')"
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
                            <td colspan="7" class="px-3 py-6 text-center text-xs text-[#605E5C]">
                                Belum ada kategori issue.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Edit Category Modal --}}
    <div
        x-show="editModalOpen"
        x-cloak
        @keydown.escape.window="editModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            @click.outside="editModalOpen = false"
            class="w-full max-w-md rounded-sm border border-[#E1DFDD] bg-white"
        >
            <div class="flex items-center justify-between border-b border-[#E1DFDD] bg-[#F8F9FA] px-4 py-3">
                <h3 class="text-sm font-bold text-[#252423]">Edit Kategori Issue</h3>
                <button type="button" @click="editModalOpen = false" class="text-lg text-[#605E5C]">&times;</button>
            </div>

            <form method="POST" :action="editTarget.action" class="space-y-3 p-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_group_name" class="block text-xs font-semibold text-[#252423]">Grup Kategori</label>
                    <input
                        id="edit_group_name"
                        name="group_name"
                        type="text"
                        required
                        maxlength="50"
                        x-model="editTarget.group_name"
                        :readonly="editTarget.is_other"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs text-[#252423] read-only:bg-[#F3F2F1] focus:border-[#005A9E] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="edit_symptom_label" class="block text-xs font-semibold text-[#252423]">Label Gejala</label>
                    <input
                        id="edit_symptom_label"
                        name="symptom_label"
                        type="text"
                        required
                        maxlength="150"
                        x-model="editTarget.symptom_label"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                </div>

                <div x-show="!editTarget.is_other">
                    <p class="block text-xs font-semibold text-[#252423]">Tipe Device Terkait</p>
                    <div class="mt-1.5 flex flex-wrap gap-2">
                        @foreach ($deviceCategories as $device)
                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-sm border border-[#E1DFDD] bg-[#FAF9F8] px-2.5 py-1 text-xs text-[#252423]">
                                <input
                                    type="checkbox"
                                    name="device_category_ids[]"
                                    value="{{ $device->id }}"
                                    x-model="editTarget.device_category_ids"
                                    class="rounded-sm border-[#E1DFDD] text-[#005A9E] focus:ring-0"
                                >
                                <span>{{ $device->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <label x-show="!editTarget.is_other" class="flex items-center gap-2 text-xs text-[#252423]">
                    <input
                        type="checkbox"
                        name="is_self_solvable"
                        value="1"
                        x-model="editTarget.is_self_solvable"
                        class="rounded-sm border-[#E1DFDD] text-[#005A9E] focus:ring-0"
                    >
                    <span>Potensi Self-Solvable</span>
                </label>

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
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
