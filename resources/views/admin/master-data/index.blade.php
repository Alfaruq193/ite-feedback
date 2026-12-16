@extends('layouts.admin')

@section('title', 'Master Data — Departemen & Lokasi')

@section('content')
<div
    x-data="{
        editModalOpen: false,
        editTitle: '',
        editAction: '',
        editName: '',
        openEdit(title, action, name) {
            this.editTitle = title;
            this.editAction = action;
            this.editName = name;
            this.editModalOpen = true;
        }
    }"
    class="space-y-4"
>
    <div>
        <h1 class="text-lg font-bold tracking-tight text-[#252423]">Master Data</h1>
        <p class="text-xs text-[#605E5C]">Semua perubahan Departemen, Lokasi, Kategori Device, dan Kategori Issue langsung tersinkron secara dinamis ke form QR dan analitik.</p>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-sm border border-[#E1DFDD] bg-white px-3.5 py-2.5">
            <p class="text-[11px] font-medium text-[#605E5C]">Departemen</p>
            <p class="mt-0.5 text-xl font-bold text-[#252423] tabular-nums">{{ $departments->count() }}</p>
        </div>
        <div class="rounded-sm border border-[#E1DFDD] bg-white px-3.5 py-2.5">
            <p class="text-[11px] font-medium text-[#605E5C]">Lokasi</p>
            <p class="mt-0.5 text-xl font-bold text-[#252423] tabular-nums">{{ $locations->count() }}</p>
        </div>
        <a href="{{ route('admin.devices.index') }}" class="rounded-sm border border-[#E1DFDD] bg-white px-3.5 py-2.5 transition hover:border-[#005A9E]">
            <p class="text-[11px] font-medium text-[#005A9E]">Kategori Device &rarr;</p>
            <p class="mt-0.5 text-xl font-bold text-[#252423] tabular-nums">{{ $deviceCount }}</p>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="rounded-sm border border-[#E1DFDD] bg-white px-3.5 py-2.5 transition hover:border-[#005A9E]">
            <p class="text-[11px] font-medium text-[#005A9E]">Kategori Issue &rarr;</p>
            <p class="mt-0.5 text-xl font-bold text-[#252423] tabular-nums">{{ $categoryCount }}</p>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        {{-- Departemen Panel --}}
        <section class="rounded-sm border border-[#E1DFDD] bg-white">
            <div class="border-b border-[#E1DFDD] px-4 py-3">
                <h2 class="text-sm font-bold text-[#252423]">Departemen ({{ $departments->count() }})</h2>
                <form method="POST" action="{{ route('admin.departments.store') }}" class="mt-2.5 flex gap-2">
                    @csrf
                    <input
                        name="name"
                        type="text"
                        required
                        maxlength="100"
                        placeholder="Nama departemen baru..."
                        class="block flex-1 rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="rounded-sm bg-[#1B2A4A] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                    >
                        + Tambah
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-left text-[12.5px]">
                    <thead>
                        <tr class="border-b-2 border-[#E1DFDD] bg-[#F8F9FA] text-[11px] font-semibold text-[#605E5C] uppercase">
                            <th class="px-3 py-2">Nama Departemen</th>
                            <th class="px-3 py-2 text-right">Feedback</th>
                            <th class="px-3 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1DFDD]">
                        @forelse ($departments as $department)
                            <tr class="odd:bg-white even:bg-[#FAF9F8] hover:bg-[#EFF6FC]/60">
                                <td class="px-3 py-2 font-medium text-[#252423]">{{ $department->name }}</td>
                                <td class="px-3 py-2 text-right font-mono text-xs text-[#605E5C] tabular-nums">
                                    {{ $department->feedbacks_count }}
                                </td>
                                <td class="px-3 py-2 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @php
                                            $deptUpdateUrl = route('admin.departments.update', $department);
                                        @endphp
                                        <button
                                            type="button"
                                            x-on:click="openEdit('Edit Departemen', {{ \Illuminate\Support\Js::from($deptUpdateUrl) }}, {{ \Illuminate\Support\Js::from($department->name) }})"
                                            class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1 text-[11px] font-medium text-[#252423] hover:bg-[#F3F2F1]"
                                        >
                                            Edit
                                        </button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.departments.destroy', $department) }}"
                                            onsubmit="return confirm('Hapus departemen ini?')"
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
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-6 text-center text-xs text-[#605E5C]">Belum ada data departemen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Lokasi Panel --}}
        <section class="rounded-sm border border-[#E1DFDD] bg-white">
            <div class="border-b border-[#E1DFDD] px-4 py-3">
                <h2 class="text-sm font-bold text-[#252423]">Lokasi ({{ $locations->count() }})</h2>
                <form method="POST" action="{{ route('admin.locations.store') }}" class="mt-2.5 flex gap-2">
                    @csrf
                    <input
                        name="name"
                        type="text"
                        required
                        maxlength="100"
                        placeholder="Nama lokasi baru..."
                        class="block flex-1 rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="rounded-sm bg-[#1B2A4A] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                    >
                        + Tambah
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-left text-[12.5px]">
                    <thead>
                        <tr class="border-b-2 border-[#E1DFDD] bg-[#F8F9FA] text-[11px] font-semibold text-[#605E5C] uppercase">
                            <th class="px-3 py-2">Nama Lokasi</th>
                            <th class="px-3 py-2 text-right">Feedback</th>
                            <th class="px-3 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1DFDD]">
                        @forelse ($locations as $location)
                            <tr class="odd:bg-white even:bg-[#FAF9F8] hover:bg-[#EFF6FC]/60">
                                <td class="px-3 py-2 font-medium text-[#252423]">{{ $location->name }}</td>
                                <td class="px-3 py-2 text-right font-mono text-xs text-[#605E5C] tabular-nums">
                                    {{ $location->feedbacks_count }}
                                </td>
                                <td class="px-3 py-2 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @php
                                            $locationUpdateUrl = route('admin.locations.update', $location);
                                        @endphp
                                        <button
                                            type="button"
                                            x-on:click="openEdit('Edit Lokasi', {{ \Illuminate\Support\Js::from($locationUpdateUrl) }}, {{ \Illuminate\Support\Js::from($location->name) }})"
                                            class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1 text-[11px] font-medium text-[#252423] hover:bg-[#F3F2F1]"
                                        >
                                            Edit
                                        </button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.locations.destroy', $location) }}"
                                            onsubmit="return confirm('Hapus lokasi ini?')"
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
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-6 text-center text-xs text-[#605E5C]">Belum ada data lokasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Shared Edit Modal --}}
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
                <h3 class="text-sm font-bold text-[#252423]" x-text="editTitle"></h3>
                <button type="button" @click="editModalOpen = false" class="text-lg text-[#605E5C]">&times;</button>
            </div>

            <form method="POST" :action="editAction" class="space-y-4 p-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_master_name" class="block text-xs font-semibold text-[#252423]">Nama</label>
                    <input
                        id="edit_master_name"
                        name="name"
                        type="text"
                        required
                        maxlength="100"
                        x-model="editName"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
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
