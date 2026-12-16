@extends('layouts.admin')

@section('title', 'Dashboard — IT Support Feedback Analytics')

@section('content')
<div
    x-data="{
        verifyModalOpen: false,
        verifyMode: 'existing',
        selectableDevices: {{ \Illuminate\Support\Js::from($selectableDevices->map(fn ($d) => ['id' => (string) $d->id, 'name' => $d->name])->values()) }},
        verifyDeviceIds: [],
        verifyTarget: { action: '', ticket: '', employee: '', device: '', otherDesc: '', notes: '', verifiedCategoryId: '' },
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
    {{-- Report Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-lg font-bold tracking-tight text-[#252423]">IT Support Feedback Analytics</h1>
            <p class="text-xs text-[#605E5C]">
                Power BI Analytical View &bull; Terakhir diperbarui {{ now()->format('d/m/Y H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#252423] hover:bg-[#F8F9FA]"
            >
                Reset Slicer
            </a>
            <a
                href="{{ route('admin.export', request()->query()) }}"
                class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#252423] hover:bg-[#F8F9FA]"
            >
                Export CSV
            </a>
            <a
                href="{{ route('admin.qr.index') }}"
                class="rounded-sm bg-[#1B2A4A] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
            >
                Generate QR Baru
            </a>
        </div>
    </div>

    {{-- Top Power BI Slicer Bar --}}
    <form
        method="GET"
        action="{{ route('admin.dashboard') }}"
        class="rounded-sm border border-[#E1DFDD] bg-white p-3"
    >
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-6">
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

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-sm bg-[#005A9E] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                >
                    Terapkan
                </button>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs font-medium text-[#605E5C] hover:bg-[#F3F2F1]"
                >
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Row 1: 4 Power BI KPI Callout Tiles (NO decorative icons) --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-sm border border-[#E1DFDD] bg-white px-4 py-3.5">
            <p class="text-xs font-medium text-[#605E5C]">Total Feedback</p>
            <p class="mt-1.5 text-[28px] leading-tight font-bold text-[#252423] tabular-nums">
                {{ number_format($totalFeedback) }}
            </p>
            <p class="mt-1 text-[11px] text-[#605E5C] tabular-nums">
                +{{ number_format($todayCount) }} masuk hari ini
            </p>
        </div>

        <div class="rounded-sm border border-[#E1DFDD] bg-white px-4 py-3.5">
            <p class="text-xs font-medium text-[#605E5C]">Kepuasan Layanan (CSAT)</p>
            <p class="mt-1.5 text-[28px] leading-tight font-bold text-[#107C10] tabular-nums">
                {{ number_format($csatPercentage, 1) }}%
            </p>
            <p class="mt-1 text-[11px] text-[#605E5C] tabular-nums">
                {{ number_format($satisfiedCount) }} dari {{ number_format($totalFeedback) }} Puas / Sangat Puas
            </p>
        </div>

        <div class="rounded-sm border border-[#E1DFDD] bg-white px-4 py-3.5">
            <p class="text-xs font-medium text-[#605E5C]">Potensi Self-Solving</p>
            <p class="mt-1.5 text-[28px] leading-tight font-bold text-[#118DFF] tabular-nums">
                {{ number_format($selfSolvingPercentage, 1) }}%
            </p>
            <p class="mt-1 text-[11px] text-[#605E5C] tabular-nums">
                {{ number_format($selfSolvableCount) }} kendala dapat diselesaikan mandiri
            </p>
        </div>

        <div class="rounded-sm border border-[#E1DFDD] bg-white px-4 py-3.5">
            <p class="text-xs font-medium text-[#605E5C]">Perlu Verifikasi (Lainnya)</p>
            <p class="mt-1.5 text-[28px] leading-tight font-bold tabular-nums {{ $pendingVerificationCount > 0 ? 'text-[#E66C37]' : 'text-[#252423]' }}">
                {{ number_format($pendingVerificationCount) }}
            </p>
            <p class="mt-1 text-[11px] text-[#605E5C]">
                @if ($pendingVerificationCount > 0)
                    <a href="{{ route('admin.feedbacks.index', ['verification_status' => 'needs_review']) }}" class="font-medium text-[#005A9E] hover:underline">
                        Tinjau laporan kategori 'Lainnya' &rarr;
                    </a>
                @else
                    Semua laporan 'Lainnya' sudah terverifikasi
                @endif
            </p>
        </div>
    </div>

    {{-- Row 2: Primary Analytical Visuals (7/5 Split) --}}
    <div class="grid grid-cols-1 gap-3 lg:grid-cols-12">
        {{-- Left: Horizontal Bar Chart --}}
        <section class="rounded-sm border border-[#E1DFDD] bg-white p-4 lg:col-span-7">
            <div class="mb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#252423]">Top Masalah Terbanyak (Kategori Issue)</h2>
                    <p class="text-[11px] text-[#605E5C]">Menggunakan kategori terverifikasi bila tersedia (COALESCE)</p>
                </div>
                <span class="text-[11px] font-medium text-[#605E5C]">Top 10</span>
            </div>

            @if ($topIssues->isEmpty())
                <div class="flex h-64 items-center justify-center text-xs text-[#605E5C]">
                    Belum ada data feedback pada filter aktif.
                </div>
            @else
                <div class="relative h-72">
                    <canvas id="topIssuesChart"></canvas>
                </div>
            @endif
        </section>

        {{-- Right: Donut Chart --}}
        <section class="rounded-sm border border-[#E1DFDD] bg-white p-4 lg:col-span-5">
            <div class="mb-3">
                <h2 class="text-sm font-bold text-[#252423]">Distribusi per Departemen</h2>
                <p class="text-[11px] text-[#605E5C]">Proporsi laporan perbaikan per unit kerja</p>
            </div>

            @if ($departmentDistribution->isEmpty())
                <div class="flex h-64 items-center justify-center text-xs text-[#605E5C]">
                    Belum ada data departemen pada filter aktif.
                </div>
            @else
                @php
                    $donutColors = ['#118DFF', '#12239E', '#005A9E', '#0099BC', '#6B007B', '#E66C37', '#B3B0AD'];
                @endphp
                <div class="grid grid-cols-1 items-center gap-4 sm:grid-cols-12">
                    <div class="relative mx-auto h-56 w-56 sm:col-span-7">
                        <canvas id="departmentDonutChart"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-[#252423] tabular-nums">{{ number_format($totalFeedback) }}</span>
                            <span class="text-[11px] text-[#605E5C]">Total</span>
                        </div>
                    </div>

                    <div class="space-y-2 sm:col-span-5">
                        @foreach ($departmentDistribution as $index => $item)
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span
                                        class="h-2.5 w-2.5 shrink-0 rounded-xs"
                                        style="background-color: {{ $donutColors[$index % count($donutColors)] }}"
                                    ></span>
                                    <span class="truncate text-[#252423]">{{ $item['label'] }}</span>
                                </div>
                                <span class="shrink-0 font-semibold text-[#252423] tabular-nums">
                                    {{ number_format($item['percentage'], 1) }}%
                                    <span class="font-normal text-[#605E5C]">({{ $item['total'] }})</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>

    {{-- Row 3A: Daily Trend Line Chart --}}
    <section class="rounded-sm border border-[#E1DFDD] bg-white p-4">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-[#252423]">Tren Laporan Harian</h2>
                <p class="text-[11px] text-[#605E5C]">Volume feedback masuk berdasarkan rentang tanggal aktif</p>
            </div>
        </div>

        @if ($dailyTrend->isEmpty())
            <div class="flex h-44 items-center justify-center text-xs text-[#605E5C]">
                Belum ada data tren pada filter aktif.
            </div>
        @else
            <div class="relative h-48">
                <canvas id="dailyTrendChart"></canvas>
            </div>
        @endif
    </section>

    {{-- Row 3B: 10 Feedback Terbaru High-Density Power BI Table --}}
    <section class="rounded-sm border border-[#E1DFDD] bg-white">
        <div class="flex items-center justify-between border-b border-[#E1DFDD] px-4 py-3">
            <div>
                <h2 class="text-sm font-bold text-[#252423]">10 Feedback Terbaru</h2>
                <p class="text-[11px] text-[#605E5C]">Aktivitas feedback terkini yang sesuai filter aktif</p>
            </div>
            <a
                href="{{ route('admin.feedbacks.index', request()->query()) }}"
                class="text-xs font-semibold text-[#005A9E] hover:underline"
            >
                Lihat Semua &rarr;
            </a>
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
                        <th class="w-[132px] px-3.5 py-2.5 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDEBE9] bg-white">
                    @forelse ($recentFeedbacks as $feedback)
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
                                @if ($needsReview)
                                    @php
                                        $verifyPayload = [
                                            'action' => route('admin.feedbacks.verify', $feedback),
                                            'ticket' => $feedback->ticketCode(),
                                            'employee' => $feedback->employee_name,
                                            'device' => $feedback->device_type,
                                            'otherDesc' => $feedback->other_problem_desc ?? '',
                                            'notes' => $feedback->additional_notes ?? '',
                                            'verifiedCategoryId' => (string) ($feedback->verified_category_id ?? ''),
                                        ];
                                    @endphp
                                    <button
                                        type="button"
                                        x-on:click="openVerify({{ \Illuminate\Support\Js::from($verifyPayload) }})"
                                        class="inline-flex h-7 w-[108px] cursor-pointer items-center justify-center gap-1 rounded-md border border-[#E66C37] bg-[#FFF8F5] text-[11px] font-semibold text-[#D83B01] transition hover:bg-[#E66C37] hover:text-white"
                                    >
                                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        <span>Verifikasi</span>
                                    </button>
                                @else
                                    <span class="inline-flex h-7 w-[108px] items-center justify-center gap-1 rounded-md border border-emerald-200 bg-emerald-50 text-[11px] font-semibold text-emerald-700">
                                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        <span>Terverifikasi</span>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-xs text-[#605E5C]">
                                Tidak ada data feedback untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('admin.partials.verify-modal')
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const Chart = window.Chart;
    if (!Chart) {
        return;
    }

    const topIssues = @json($topIssues);
    const departmentDistribution = @json($departmentDistribution);
    const dailyTrend = @json($dailyTrend);

    const topIssuesCanvas = document.getElementById('topIssuesChart');
    if (topIssuesCanvas && topIssues.length > 0) {
        new Chart(topIssuesCanvas, {
            type: 'bar',
            data: {
                labels: topIssues.map(item => item.label),
                datasets: [{
                    label: 'Jumlah Kasus',
                    data: topIssues.map(item => item.total),
                    backgroundColor: topIssues.map(item => item.is_other ? '#E66C37' : '#12239E'),
                    borderRadius: 2,
                    barThickness: 18,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { right: 28 },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#252423',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        cornerRadius: 2,
                        padding: 8,
                    },
                    datalabels: {
                        display: true,
                        anchor: 'end',
                        align: 'end',
                        offset: 4,
                        color: '#252423',
                        font: { size: 11, weight: '600' },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#605E5C', font: { size: 11 } },
                        grid: { color: '#F3F2F1' },
                        border: { color: '#E1DFDD' },
                    },
                    y: {
                        ticks: { color: '#252423', font: { size: 11 } },
                        grid: { display: false },
                        border: { color: '#E1DFDD' },
                    },
                },
            },
        });
    }

    const donutCanvas = document.getElementById('departmentDonutChart');
    if (donutCanvas && departmentDistribution.length > 0) {
        const donutColors = ['#118DFF', '#12239E', '#005A9E', '#0099BC', '#6B007B', '#E66C37', '#B3B0AD'];
        new Chart(donutCanvas, {
            type: 'doughnut',
            data: {
                labels: departmentDistribution.map(item => item.label),
                datasets: [{
                    data: departmentDistribution.map(item => item.total),
                    backgroundColor: departmentDistribution.map((_, idx) => donutColors[idx % donutColors.length]),
                    borderColor: '#FFFFFF',
                    borderWidth: 2,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#252423',
                        cornerRadius: 2,
                        padding: 8,
                        callbacks: {
                            label: (ctx) => {
                                const item = departmentDistribution[ctx.dataIndex];
                                return ` ${item.label}: ${item.total} (${item.percentage}%)`;
                            },
                        },
                    },
                    datalabels: { display: false },
                },
            },
        });
    }

    const trendCanvas = document.getElementById('dailyTrendChart');
    if (trendCanvas && dailyTrend.length > 0) {
        new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: dailyTrend.map(item => item.label),
                datasets: [{
                    label: 'Jumlah Feedback',
                    data: dailyTrend.map(item => item.total),
                    borderColor: '#118DFF',
                    backgroundColor: 'rgba(17, 141, 255, 0.10)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#118DFF',
                    fill: true,
                    tension: 0.25,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#252423',
                        cornerRadius: 2,
                        padding: 8,
                    },
                    datalabels: {
                        display: true,
                        align: 'top',
                        offset: 3,
                        color: '#252423',
                        font: { size: 10, weight: '600' },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#605E5C', font: { size: 11 } },
                        grid: { color: '#F3F2F1' },
                        border: { color: '#E1DFDD' },
                    },
                    x: {
                        ticks: { color: '#605E5C', font: { size: 11 } },
                        grid: { display: false },
                        border: { color: '#E1DFDD' },
                    },
                },
            },
        });
    }
});
</script>
@endpush
