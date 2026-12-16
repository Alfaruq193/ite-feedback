@extends('layouts.admin')

@section('title', 'Data Feedback — Arsip Lengkap')

@section('content')
<div
    x-data="{
        detailModalOpen: false,
        detailTarget: {},
        verifyModalOpen: false,
        verifyMode: 'existing',
        selectableDevices: {{ \Illuminate\Support\Js::from($selectableDevices->map(fn ($d) => ['id' => (string) $d->id, 'name' => $d->name])->values()) }},
        verifyDeviceIds: [],
        verifyTarget: { action: '', ticket: '', employee: '', device: '', otherDesc: '', notes: '', verifiedCategoryId: '' },
        openDetail(payload) {
            this.detailTarget = payload;
            this.detailModalOpen = true;
        },
        openVerify(payload) {
            this.verifyTarget = payload;
            this.verifyMode = 'existing';
            const matched = this.selectableDevices.find(d => d.name === payload.device);
            this.verifyDeviceIds = matched ? [matched.id] : [];
            this.verifyModalOpen = true;
        }
    }"
    class="space-y-4"
>
    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-lg font-bold tracking-tight text-[#252423]">Data Feedback (Arsip Lengkap)</h1>
            <p class="text-xs text-[#605E5C]">
                Menampilkan seluruh riwayat feedback dengan pencarian, multi-filter, dan pagination server-side
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a
                href="{{ route('admin.feedbacks.index') }}"
                class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#252423] hover:bg-[#F8F9FA]"
            >
                Reset Filter
            </a>
            <a
                href="{{ route('admin.export', request()->query()) }}"
                class="rounded-sm bg-[#1B2A4A] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
            >
                Export CSV ({{ number_format($feedbacks->total()) }})
            </a>
        </div>
    </div>

    {{-- Search & Multi-Filter Slicer Toolbar --}}
    <form
        method="GET"
        action="{{ route('admin.feedbacks.index') }}"
        class="rounded-sm border border-[#E1DFDD] bg-white p-3"
    >
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-5">
            <div class="lg:col-span-2">
                <label for="search" class="block text-[11px] font-semibold text-[#605E5C]">Cari Karyawan / Kendala / Catatan</label>
                <input
                    id="search"
                    name="search"
                    type="text"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Ketik nama karyawan, deskripsi 'Lainnya', atau catatan..."
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] placeholder-[#A19F9D] focus:border-[#005A9E] focus:outline-none"
                >
            </div>

            <div>
                <label for="date_from" class="block text-[11px] font-semibold text-[#605E5C]">Dari Tanggal</label>
                <input
                    id="date_from"
                    name="date_from"
                    type="date"
                    value="{{ $filters['date_from'] ?? '' }}"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
            </div>

            <div>
                <label for="date_to" class="block text-[11px] font-semibold text-[#605E5C]">Sampai Tanggal</label>
                <input
                    id="date_to"
                    name="date_to"
                    type="date"
                    value="{{ $filters['date_to'] ?? '' }}"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
            </div>

            <div>
                <label for="verification_status" class="block text-[11px] font-semibold text-[#605E5C]">Status Verifikasi</label>
                <select
                    id="verification_status"
                    name="verification_status"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
                    <option value="">Semua</option>
                    <option value="needs_review" @selected(($filters['verification_status'] ?? '') === 'needs_review')>Perlu Review / Lainnya</option>
                    <option value="verified" @selected(($filters['verification_status'] ?? '') === 'verified')>Terverifikasi</option>
                </select>
            </div>

            <div>
                <label for="department_id" class="block text-[11px] font-semibold text-[#605E5C]">Departemen</label>
                <select
                    id="department_id"
                    name="department_id"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
                    <option value="">Semua Departemen</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) ($filters['department_id'] ?? '') === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="location_id" class="block text-[11px] font-semibold text-[#605E5C]">Lokasi</label>
                <select
                    id="location_id"
                    name="location_id"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
                    <option value="">Semua Lokasi</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" @selected((string) ($filters['location_id'] ?? '') === (string) $location->id)>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="device_type" class="block text-[11px] font-semibold text-[#605E5C]">Jenis Device</label>
                <select
                    id="device_type"
                    name="device_type"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
                    <option value="">Semua Device</option>
                    @foreach ($deviceNames as $deviceName)
                        <option value="{{ $deviceName }}" @selected(($filters['device_type'] ?? '') === $deviceName)>
                            {{ $deviceName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category_id" class="block text-[11px] font-semibold text-[#605E5C]">Kategori Issue</label>
                <select
                    id="category_id"
                    name="category_id"
                    class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($allCategories as $groupName => $items)
                        <optgroup label="{{ $groupName }}">
                            @foreach ($items as $category)
                                <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                                    {{ $category->symptom_label }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="satisfaction_score" class="block text-[11px] font-semibold text-[#605E5C]">Kepuasan</label>
                    <select
                        id="satisfaction_score"
                        name="satisfaction_score"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                        <option value="">Semua</option>
                        @foreach ($satisfactionScores as $score)
                            <option value="{{ $score->value }}" @selected((string) ($filters['satisfaction_score'] ?? '') === (string) $score->value)>
                                {{ $score->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="per_page" class="block text-[11px] font-semibold text-[#605E5C]">Baris</label>
                    <select
                        id="per_page"
                        name="per_page"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-2 py-1.5 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                        @foreach ([25, 50, 100] as $size)
                            <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="mt-3 flex items-center justify-between border-t border-[#F3F2F1] pt-2.5">
            <p class="text-[11px] text-[#605E5C] tabular-nums">
                Menampilkan {{ $feedbacks->firstItem() ?? 0 }}&ndash;{{ $feedbacks->lastItem() ?? 0 }} dari {{ number_format($feedbacks->total()) }} baris
            </p>
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('admin.feedbacks.index') }}"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#605E5C] hover:bg-[#F3F2F1]"
                >
                    Bersihkan Filter
                </a>
                <button
                    type="submit"
                    class="rounded-sm bg-[#005A9E] px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                >
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    {{-- High-Density Archive Table --}}
    <section class="overflow-hidden rounded-sm border border-[#E1DFDD] bg-white">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E1DFDD] bg-white px-4 py-3">
            <div class="flex items-center gap-2">
                <h2 class="text-xs font-bold tracking-wide text-[#252423] uppercase">Daftar Riwayat Feedback</h2>
                <span class="rounded-sm border border-[#E1DFDD] bg-[#F8F9FA] px-2 py-0.5 text-[11px] font-semibold text-[#605E5C] tabular-nums">
                    {{ number_format($feedbacks->total()) }} total
                </span>
            </div>
            <p class="text-[11px] text-[#605E5C] tabular-nums">
                Halaman {{ $feedbacks->currentPage() }} dari {{ $feedbacks->lastPage() }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-left text-[12.5px]">
                <thead>
                    <tr class="border-b border-[#D2D0CE] bg-[#F8FAFC] text-[11px] font-bold tracking-wider text-[#475569] uppercase">
                        <th class="w-[96px] px-3.5 py-2.5 whitespace-nowrap">ID Tiket</th>
                        <th class="w-[136px] px-3.5 py-2.5 whitespace-nowrap">Tanggal &amp; Jam</th>
                        <th class="min-w-[140px] px-3.5 py-2.5 whitespace-nowrap">Karyawan</th>
                        <th class="px-3.5 py-2.5 whitespace-nowrap">Departemen</th>
                        <th class="px-3.5 py-2.5 whitespace-nowrap">Lokasi</th>
                        <th class="px-3.5 py-2.5 whitespace-nowrap">Tipe Device</th>
                        <th class="min-w-[210px] px-3.5 py-2.5">Kategori Issue</th>
                        <th class="w-[124px] px-3.5 py-2.5 text-center whitespace-nowrap">Kepuasan</th>
                        <th class="w-[196px] px-3.5 py-2.5 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDEBE9] bg-white">
                    @forelse ($feedbacks as $feedback)
                        @php
                            $effectiveCategory = $feedback->effectiveCategory();
                            $needsReview = $feedback->needsVerification();
                        @endphp
                        <tr class="align-middle transition-colors odd:bg-white even:bg-[#FAF9F8]/60 hover:bg-[#F5F9FF]">
                            <td class="px-3.5 py-3 whitespace-nowrap">
                                <span class="inline-flex h-6 items-center justify-center rounded-md border border-[#E2E8F0] bg-[#F8FAFC] px-2 font-mono text-[11px] font-semibold text-[#334155] tabular-nums">
                                    {{ $feedback->ticketCode() }}
                                </span>
                            </td>
                            <td class="px-3.5 py-3 whitespace-nowrap tabular-nums">
                                <span class="text-xs font-semibold text-[#1E293B]">{{ $feedback->created_at?->format('d/m/Y') }}</span>
                                <span class="ml-1 text-[11px] text-[#64748B]">{{ $feedback->created_at?->format('H:i') }}</span>
                            </td>
                            <td class="px-3.5 py-3 font-semibold text-[#1E293B] whitespace-nowrap">
                                {{ $feedback->employee_name }}
                            </td>
                            <td class="px-3.5 py-3 text-xs font-medium text-[#334155] whitespace-nowrap">
                                {{ $feedback->department?->name }}
                            </td>
                            <td class="px-3.5 py-3 text-xs text-[#64748B] whitespace-nowrap">
                                {{ $feedback->location?->name }}
                            </td>
                            <td class="px-3.5 py-3 whitespace-nowrap">
                                <span class="inline-flex h-6 items-center rounded-md border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 text-[11px] font-medium text-[#334155]">
                                    {{ $feedback->device_type }}
                                </span>
                            </td>
                            <td class="max-w-[280px] px-3.5 py-3">
                                @if ($needsReview)
                                    <span class="inline-flex items-center gap-1.5 rounded-md border border-[#F3D5C5] bg-[#FFF8F5] px-2 py-0.5 text-[11px] font-semibold text-[#D83B01]">
                                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#E66C37]"></span>
                                        <span>Lainnya (Perlu Review)</span>
                                    </span>
                                    @if ($feedback->other_problem_desc)
                                        <p class="mt-1 truncate text-[11px] text-[#64748B]" title="{{ $feedback->other_problem_desc }}">
                                            {{ $feedback->other_problem_desc }}
                                        </p>
                                    @endif
                                @else
                                    <div class="flex items-center gap-2">
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-[#0284C7]"></span>
                                        <span class="truncate text-xs font-medium text-[#1E293B]" title="{{ $effectiveCategory?->symptom_label ?? '-' }}">
                                            {{ $effectiveCategory?->symptom_label ?? '-' }}
                                        </span>
                                    </div>
                                    @if ($feedback->verified_category_id !== null)
                                        <p class="mt-0.5 pl-4 text-[10.5px] text-[#64748B]">Dikoreksi dari kategori Lainnya</p>
                                    @endif
                                @endif
                            </td>
                            <td class="px-3.5 py-3 text-center whitespace-nowrap">
                                @php
                                    $scoreBadge = match ($feedback->satisfaction_score) {
                                        3 => ['wrap' => 'border-emerald-200 bg-emerald-50 text-emerald-700', 'dot' => 'bg-emerald-500'],
                                        2 => ['wrap' => 'border-sky-200 bg-sky-50 text-sky-700', 'dot' => 'bg-sky-500'],
                                        default => ['wrap' => 'border-rose-200 bg-rose-50 text-rose-700', 'dot' => 'bg-rose-500'],
                                    };
                                @endphp
                                <span class="inline-flex h-6 w-[104px] items-center justify-center gap-1.5 rounded-full border text-[11px] font-semibold {{ $scoreBadge['wrap'] }}">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $scoreBadge['dot'] }}"></span>
                                    <span>{{ $feedback->satisfactionLabel() }}</span>
                                </span>
                            </td>
                            <td class="px-3.5 py-3 text-center whitespace-nowrap">
                                @php
                                    $verifyPayload = [
                                        'action' => route('admin.feedbacks.verify', $feedback),
                                        'ticket' => $feedback->ticketCode(),
                                        'employee' => $feedback->employee_name,
                                        'device' => $feedback->device_type,
                                        'otherDesc' => $feedback->other_problem_desc ?? ($feedback->problemCategory?->symptom_label ?? ''),
                                        'notes' => $feedback->additional_notes ?? '',
                                        'verifiedCategoryId' => (string) ($feedback->verified_category_id ?? ''),
                                    ];

                                    $detailPayload = [
                                        'ticket' => $feedback->ticketCode(),
                                        'id' => $feedback->id,
                                        'createdAt' => $feedback->created_at?->format('d/m/Y H:i:s') ?? '-',
                                        'employee' => $feedback->employee_name,
                                        'department' => $feedback->department?->name ?? '-',
                                        'location' => $feedback->location?->name ?? '-',
                                        'device' => $feedback->device_type,
                                        'originalCategory' => $feedback->problemCategory?->symptom_label ?? '-',
                                        'otherDesc' => $feedback->other_problem_desc ?? '-',
                                        'verifiedCategory' => $feedback->verifiedCategory?->symptom_label ?? 'Belum diverifikasi / Sesuai asli',
                                        'effectiveCategory' => $effectiveCategory?->symptom_label ?? '-',
                                        'selfSolvable' => ($effectiveCategory?->is_self_solvable ?? false) ? 'Ya' : 'Tidak',
                                        'satisfaction' => $feedback->satisfactionLabel().' (Skor '.$feedback->satisfaction_score.')',
                                        'notes' => $feedback->additional_notes ?? '-',
                                        'qrTokenId' => $feedback->qr_token_id,
                                        'verify' => $verifyPayload,
                                    ];
                                @endphp
                                <div class="inline-grid grid-cols-[64px_108px] items-center gap-1.5">
                                    <button
                                        type="button"
                                        x-on:click="openDetail({{ \Illuminate\Support\Js::from($detailPayload) }})"
                                        class="inline-flex h-7 w-full cursor-pointer items-center justify-center rounded-md border border-[#D2D0CE] bg-white text-[11px] font-semibold text-[#252423] transition hover:border-[#005A9E] hover:bg-[#EFF6FC] hover:text-[#005A9E]"
                                    >
                                        Detail
                                    </button>

                                    @if ($needsReview)
                                        <button
                                            type="button"
                                            x-on:click="openVerify({{ \Illuminate\Support\Js::from($verifyPayload) }})"
                                            class="inline-flex h-7 w-full cursor-pointer items-center justify-center gap-1 rounded-md border border-[#E66C37] bg-[#FFF8F5] text-[11px] font-semibold text-[#D83B01] transition hover:bg-[#E66C37] hover:text-white"
                                        >
                                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            <span>Verifikasi</span>
                                        </button>
                                    @else
                                        <span class="inline-flex h-7 w-full items-center justify-center gap-1 rounded-md border border-emerald-200 bg-emerald-50 text-[11px] font-semibold text-emerald-700">
                                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                            <span>Terverifikasi</span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center text-xs text-[#605E5C]">
                                Tidak ada data feedback yang cocok dengan filter pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($feedbacks->hasPages())
            <div class="border-t border-[#E1DFDD] bg-white px-4 py-3">
                {{ $feedbacks->links('vendor.pagination.white') }}
            </div>
        @endif
    </section>

    {{-- Detail Modal --}}
    <div
        x-show="detailModalOpen"
        x-cloak
        @keydown.escape.window="detailModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            @click.outside="detailModalOpen = false"
            class="w-full max-w-lg rounded-sm border border-[#E1DFDD] bg-white"
        >
            <div class="flex items-center justify-between border-b border-[#E1DFDD] bg-[#F8F9FA] px-4 py-3">
                <div>
                    <h3 class="text-sm font-bold text-[#252423]">
                        Detail Feedback <span class="text-[#005A9E]" x-text="detailTarget.ticket"></span>
                    </h3>
                    <p class="text-[11px] text-[#605E5C] tabular-nums" x-text="detailTarget.createdAt"></p>
                </div>
                <button
                    type="button"
                    @click="detailModalOpen = false"
                    class="text-lg leading-none text-[#605E5C] hover:text-[#252423]"
                    aria-label="Tutup"
                >
                    &times;
                </button>
            </div>

            <dl class="divide-y divide-[#F3F2F1] px-4 py-2 text-xs">
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Karyawan</dt>
                    <dd class="col-span-2 font-medium text-[#252423]" x-text="detailTarget.employee"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Departemen / Lokasi</dt>
                    <dd class="col-span-2 text-[#252423]">
                        <span x-text="detailTarget.department"></span> &bull; <span x-text="detailTarget.location"></span>
                    </dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Jenis Device</dt>
                    <dd class="col-span-2 text-[#252423]" x-text="detailTarget.device"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Kategori Asli User</dt>
                    <dd class="col-span-2 text-[#252423]" x-text="detailTarget.originalCategory"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Deskripsi Lainnya</dt>
                    <dd class="col-span-2 text-[#252423]" x-text="detailTarget.otherDesc"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Kategori Terverifikasi</dt>
                    <dd class="col-span-2 font-medium text-[#005A9E]" x-text="detailTarget.verifiedCategory"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Self-Solvable (Final)</dt>
                    <dd class="col-span-2 text-[#252423]" x-text="detailTarget.selfSolvable"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Kepuasan Layanan</dt>
                    <dd class="col-span-2 font-medium text-[#252423]" x-text="detailTarget.satisfaction"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">Catatan Tambahan</dt>
                    <dd class="col-span-2 whitespace-pre-line text-[#252423]" x-text="detailTarget.notes"></dd>
                </div>
                <div class="grid grid-cols-3 gap-2 py-2">
                    <dt class="font-semibold text-[#605E5C]">QR Token ID</dt>
                    <dd class="col-span-2 font-mono text-[#605E5C] tabular-nums" x-text="'#' + detailTarget.qrTokenId"></dd>
                </div>
            </dl>

            <div class="flex items-center justify-between border-t border-[#E1DFDD] px-4 py-3">
                <button
                    type="button"
                    x-show="detailTarget.verify"
                    @click="const payload = detailTarget.verify; detailModalOpen = false; openVerify(payload);"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#005A9E] hover:bg-[#EFF6FC]"
                >
                    Ubah Verifikasi
                </button>
                <button
                    type="button"
                    @click="detailModalOpen = false"
                    class="rounded-sm bg-[#1B2A4A] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    @include('admin.partials.verify-modal')
</div>
@endsection
