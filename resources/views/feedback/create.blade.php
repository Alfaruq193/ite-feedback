@extends('layouts.public')

@section('title', 'Feedback Perbaikan IT — PT. Citra Palu Minerals')

@section('content')
@php
    $initialDepartmentId = old('department_id') ? (int) old('department_id') : null;
    $initialDepartmentName = '';
    if ($initialDepartmentId !== null) {
        foreach ($departments as $dept) {
            if ($dept['id'] === $initialDepartmentId) {
                $initialDepartmentName = $dept['name'];
                break;
            }
        }
    }
    $optionsUrl = route('feedback.options', ['t' => $token]);
@endphp

<div class="relative z-10 rounded-[24px] border border-stone-200/80 bg-white px-5 py-5 shadow-[0_20px_55px_-30px_rgba(28,25,23,0.28)] sm:px-7 sm:py-6">
    {{-- Compact Centered Header --}}
    <div class="text-center">
        <div class="inline-flex items-center gap-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FBF5E6] text-[#9E701B]">
                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" aria-hidden="true">
                    <path
                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[10.5px] font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Perbaikan Selesai
            </span>
        </div>

        <h1 class="mt-2 text-lg font-semibold tracking-tight text-[#1C1917] sm:text-xl">
            Feedback Perbaikan IT
        </h1>
        <p class="mt-0.5 text-xs leading-4 text-stone-500">
            Bantu kami meningkatkan layanan dengan feedback singkat (&lt; 1 menit).
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-3 rounded-xl border border-rose-200 bg-rose-50/80 px-3 py-2 text-[11px] text-rose-700">
            <ul class="list-disc space-y-0.5 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('feedback.store') }}"
        x-data="{
            submitting: false,
            optionsUrl: @js($optionsUrl),
            lastSyncedAt: Date.now(),
            syncingOptions: false,
            departments: @js($departments),
            locations: @js($locations),
            devices: @js($deviceCategories),
            categories: @js($categoryItems),
            departmentOpen: false,
            departmentSearch: @js($initialDepartmentName),
            selectedDepartmentId: @js($initialDepartmentId),
            selectedLocationId: @js((string) old('location_id', '')),
            selectedDevice: @js((string) old('device_type', '')),
            selectedCategoryId: @js((string) old('problem_category_id', '')),
            otherCategoryId: @js((string) ($otherCategoryId ?? '')),
            satisfaction: @js((string) old('satisfaction_score', '')),
            init() {
                this.renderLocationOptions();
                this.renderDeviceOptions();
                this.renderCategoryOptions();

                window.addEventListener('focus', () => this.refreshMasterOptions(false));
                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'visible') {
                        this.refreshMasterOptions(false);
                    }
                });
                window.addEventListener('pageshow', (event) => {
                    if (event.persisted) {
                        this.refreshMasterOptions(true);
                    }
                });
            },
            async refreshMasterOptions(force = false) {
                const now = Date.now();
                if (this.syncingOptions || (!force && now - this.lastSyncedAt < 2000)) {
                    return;
                }

                this.syncingOptions = true;
                try {
                    const response = await fetch(this.optionsUrl, {
                        cache: 'no-store',
                        headers: { 'Accept': 'application/json' },
                    });

                    if (response.status === 410) {
                        window.location.reload();
                        return;
                    }

                    if (!response.ok) {
                        return;
                    }

                    const payload = await response.json();
                    this.departments = payload.departments || [];
                    this.locations = payload.locations || [];
                    this.devices = payload.devices || [];
                    this.categories = payload.categories || [];
                    this.otherCategoryId = String(payload.otherCategoryId ?? '');
                    this.lastSyncedAt = Date.now();

                    if (this.selectedDepartmentId !== null) {
                        const matchedDept = this.departments.find(d => Number(d.id) === Number(this.selectedDepartmentId));
                        if (matchedDept) {
                            this.departmentSearch = matchedDept.name;
                        } else {
                            this.selectedDepartmentId = null;
                            this.departmentSearch = '';
                        }
                    }

                    if (this.selectedLocationId && !this.locations.some(l => String(l.id) === String(this.selectedLocationId))) {
                        this.selectedLocationId = '';
                    }

                    if (this.selectedDevice && !this.devices.some(d => d.name === this.selectedDevice)) {
                        this.selectedDevice = '';
                    }

                    this.renderLocationOptions();
                    this.renderDeviceOptions();
                    this.handleDeviceChange();
                } catch (_) {
                    // Keep existing options if offline/transient error
                } finally {
                    this.syncingOptions = false;
                }
            },
            get filteredDepartments() {
                const keyword = this.departmentSearch.trim().toLowerCase();
                if (!keyword) {
                    return this.departments;
                }
                return this.departments.filter(d => d.name.toLowerCase().includes(keyword));
            },
            selectDepartment(dept) {
                this.selectedDepartmentId = dept.id;
                this.departmentSearch = dept.name;
                this.departmentOpen = false;
            },
            renderLocationOptions() {
                const select = this.$refs.locationSelect;
                if (!select) {
                    return;
                }

                select.innerHTML = '';
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = '-- Pilih Lokasi --';
                select.appendChild(placeholder);

                this.locations.forEach(loc => {
                    const opt = document.createElement('option');
                    opt.value = String(loc.id);
                    opt.textContent = loc.name;
                    select.appendChild(opt);
                });

                select.value = this.selectedLocationId;
            },
            renderDeviceOptions() {
                const select = this.$refs.deviceSelect;
                if (!select) {
                    return;
                }

                select.innerHTML = '';
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = '-- Pilih Device --';
                select.appendChild(placeholder);

                this.devices.forEach(dev => {
                    const opt = document.createElement('option');
                    opt.value = dev.name;
                    opt.textContent = dev.name;
                    select.appendChild(opt);
                });

                select.value = this.selectedDevice;
            },
            get availableCategories() {
                if (!this.selectedDevice) {
                    return [];
                }
                return this.categories.filter(cat => {
                    if (cat.is_other) {
                        return true;
                    }
                    if (!cat.device_names || cat.device_names.length === 0) {
                        return true;
                    }
                    return cat.device_names.includes(this.selectedDevice);
                });
            },
            handleDeviceChange() {
                const validIds = this.availableCategories.map(c => String(c.id));
                if (!validIds.includes(String(this.selectedCategoryId))) {
                    this.selectedCategoryId = '';
                }
                this.renderCategoryOptions();
            },
            renderCategoryOptions() {
                const select = this.$refs.categorySelect;
                if (!select) {
                    return;
                }

                select.innerHTML = '';

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = this.selectedDevice
                    ? '-- Pilih Kendala --'
                    : '-- Pilih Device dulu --';
                select.appendChild(placeholder);

                if (!this.selectedDevice) {
                    select.value = '';
                    return;
                }

                const regularItems = this.availableCategories.filter(c => !c.is_other);
                const otherItems = this.availableCategories.filter(c => c.is_other);

                const grouped = {};
                regularItems.forEach(item => {
                    if (!grouped[item.group_name]) {
                        grouped[item.group_name] = [];
                    }
                    grouped[item.group_name].push(item);
                });

                Object.entries(grouped).forEach(([groupName, items]) => {
                    const optgroup = document.createElement('optgroup');
                    optgroup.label = groupName;
                    items.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = String(item.id);
                        opt.textContent = item.symptom_label;
                        optgroup.appendChild(opt);
                    });
                    select.appendChild(optgroup);
                });

                if (otherItems.length > 0) {
                    const otherGroup = document.createElement('optgroup');
                    otherGroup.label = 'Lainnya / Other';
                    otherItems.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = String(item.id);
                        opt.textContent = item.symptom_label;
                        otherGroup.appendChild(opt);
                    });
                    select.appendChild(otherGroup);
                }

                select.value = this.selectedCategoryId;
            },
            get isOtherSelected() {
                return this.otherCategoryId !== '' && String(this.selectedCategoryId) === String(this.otherCategoryId);
            }
        }"
        @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
        class="mt-4 space-y-3"
    >
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        {{-- 1. Nama Karyawan --}}
        <div>
            <label for="employee_name" class="mb-1 block text-[11px] font-medium text-stone-600">
                Nama Karyawan <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <svg viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-stone-400" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6" />
                    <path d="M5.5 19.5c.8-3.2 3.3-5 6.5-5s5.7 1.8 6.5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                </svg>
                <input
                    id="employee_name"
                    name="employee_name"
                    type="text"
                    required
                    maxlength="100"
                    value="{{ old('employee_name') }}"
                    placeholder="Masukkan nama lengkap"
                    class="h-[38px] w-full rounded-xl border border-stone-200 bg-white pr-3 pl-9 text-xs text-[#1C1917] outline-none transition placeholder:text-stone-400 hover:border-stone-300 focus:border-[#C5922E] focus:ring-3 focus:ring-[#C5922E]/10"
                >
            </div>
        </div>

        {{-- 2 & 3. Departemen + Lokasi Side-by-Side --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            {{-- Departemen (Searchable Live Dropdown) --}}
            <div class="relative" @click.outside="departmentOpen = false">
                <label for="department_search" class="mb-1 block text-[11px] font-medium text-stone-600">
                    Departemen <span class="text-rose-600">*</span>
                </label>
                <input type="hidden" name="department_id" :value="selectedDepartmentId ?? ''" required>
                <div class="relative">
                    <input
                        id="department_search"
                        type="text"
                        autocomplete="off"
                        x-model="departmentSearch"
                        @focus="departmentOpen = true; refreshMasterOptions(false)"
                        @input="departmentOpen = true; selectedDepartmentId = null"
                        placeholder="Pilih departemen..."
                        required
                        class="h-[38px] w-full rounded-xl border border-stone-200 bg-white pr-7 pl-3 text-xs text-[#1C1917] outline-none transition placeholder:text-stone-400 hover:border-stone-300 focus:border-[#C5922E] focus:ring-3 focus:ring-[#C5922E]/10"
                    >
                    <button
                        type="button"
                        @click="departmentOpen = !departmentOpen; if (departmentOpen) refreshMasterOptions(false)"
                        class="absolute inset-y-0 right-0 flex items-center px-2 text-stone-400 hover:text-stone-600"
                        aria-label="Tampilkan daftar departemen"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
                        </svg>
                    </button>
                </div>
                <div
                    x-show="departmentOpen"
                    x-cloak
                    x-transition
                    class="absolute z-30 mt-1 max-h-40 w-full overflow-y-auto rounded-xl border border-stone-200 bg-white p-1 shadow-lg"
                >
                    <template x-for="dept in filteredDepartments" :key="dept.id">
                        <button
                            type="button"
                            @click="selectDepartment(dept)"
                            class="flex w-full items-center justify-between rounded-lg px-2.5 py-1.5 text-left text-xs transition hover:bg-[#F6F5F1]"
                            :class="selectedDepartmentId === dept.id ? 'bg-[#FBF5E6] font-semibold text-[#9E701B]' : 'text-[#1C1917]'"
                        >
                            <span x-text="dept.name"></span>
                            <span x-show="selectedDepartmentId === dept.id" class="text-[11px] text-[#9E701B]">&#10003;</span>
                        </button>
                    </template>
                    <div x-show="filteredDepartments.length === 0" class="px-2.5 py-1.5 text-[11px] text-stone-500">
                        Tidak ditemukan.
                    </div>
                </div>
            </div>

            {{-- Lokasi (Live Sync Dropdown) --}}
            <div>
                <label for="location_id" class="mb-1 block text-[11px] font-medium text-stone-600">
                    Lokasi <span class="text-rose-600">*</span>
                </label>
                <select
                    id="location_id"
                    name="location_id"
                    x-ref="locationSelect"
                    x-model="selectedLocationId"
                    @focus="refreshMasterOptions(false)"
                    required
                    class="h-[38px] w-full rounded-xl border border-stone-200 bg-white px-3 text-xs text-[#1C1917] outline-none transition hover:border-stone-300 focus:border-[#C5922E] focus:ring-3 focus:ring-[#C5922E]/10"
                >
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location['id'] }}" @selected((string) old('location_id') === (string) $location['id'])>
                            {{ $location['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- 4 & 5. Tipe Device (First) + Kendala / Masalah (Synced) Side-by-Side --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            {{-- Tipe Device --}}
            <div>
                <label for="device_type" class="mb-1 block text-[11px] font-medium text-stone-600">
                    Tipe Device <span class="text-rose-600">*</span>
                </label>
                <select
                    id="device_type"
                    name="device_type"
                    x-ref="deviceSelect"
                    x-model="selectedDevice"
                    @focus="refreshMasterOptions(false)"
                    @change="handleDeviceChange()"
                    required
                    class="h-[38px] w-full rounded-xl border border-stone-200 bg-white px-3 text-xs text-[#1C1917] outline-none transition hover:border-stone-300 focus:border-[#C5922E] focus:ring-3 focus:ring-[#C5922E]/10"
                >
                    <option value="">-- Pilih Device --</option>
                    @foreach ($deviceCategories as $device)
                        <option value="{{ $device['name'] }}" @selected((string) old('device_type') === $device['name'])>
                            {{ $device['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Kendala / Masalah --}}
            <div>
                <label for="problem_category_id" class="mb-1 block text-[11px] font-medium text-stone-600">
                    Kendala / Masalah <span class="text-rose-600">*</span>
                </label>
                <select
                    id="problem_category_id"
                    name="problem_category_id"
                    x-ref="categorySelect"
                    x-model="selectedCategoryId"
                    @focus="refreshMasterOptions(false)"
                    :disabled="!selectedDevice"
                    required
                    class="h-[38px] w-full rounded-xl border border-stone-200 bg-white px-3 text-xs text-[#1C1917] outline-none transition hover:border-stone-300 focus:border-[#C5922E] focus:ring-3 focus:ring-[#C5922E]/10 disabled:cursor-not-allowed disabled:bg-stone-100 disabled:text-stone-400"
                >
                    <option value="">-- Pilih Device dulu --</option>
                </select>
            </div>
        </div>

        {{-- Dynamic "Lainnya" Input --}}
        <div
            x-show="isOtherSelected"
            x-cloak
            x-transition
            class="rounded-xl border border-[#E7D7B6] bg-[#FBF8F1] p-2.5"
        >
            <label for="other_problem_desc" class="mb-1 block text-[11px] font-medium text-[#765213]">
                Jelaskan kendala Anda <span class="text-rose-600">*</span>
            </label>
            <input
                id="other_problem_desc"
                name="other_problem_desc"
                type="text"
                maxlength="1000"
                value="{{ old('other_problem_desc') }}"
                :required="isOtherSelected"
                placeholder="Contoh: Keyboard laptop tidak merespon tombol spacebar"
                class="h-8 w-full rounded-lg border border-[#E2D3B1] bg-white px-3 text-xs text-[#1C1917] outline-none transition placeholder:text-stone-400 focus:border-[#C5922E]"
            >
        </div>

        {{-- 6. Kepuasan Layanan (Smaller, Always-Colored Vector Emoticons) --}}
        <div>
            <span class="mb-1.5 block text-[11px] font-medium text-stone-600">
                Kepuasan Layanan <span class="text-rose-600">*</span>
            </span>
            <div class="grid grid-cols-3 gap-2.5">
                {{-- Level 1: Tidak Puas (Colored Rose/Coral Sad Vector Emoticon) --}}
                <label
                    class="relative flex cursor-pointer flex-col items-center justify-center rounded-xl border px-2.5 py-2.5 text-center transition-all"
                    :class="satisfaction === '1'
                        ? 'border-rose-400 bg-rose-50 text-rose-700 ring-3 ring-rose-500/15'
                        : 'border-stone-200 bg-white text-stone-600 hover:border-rose-200 hover:bg-rose-50/40'"
                >
                    <input
                        type="radio"
                        name="satisfaction_score"
                        value="1"
                        x-model="satisfaction"
                        required
                        class="sr-only"
                    >
                    <span
                        x-show="satisfaction === '1'"
                        x-cloak
                        class="absolute top-1.5 right-1.5 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-rose-500 text-white"
                    >
                        <svg viewBox="0 0 20 20" fill="none" class="h-2.5 w-2.5" aria-hidden="true">
                            <path d="m4.5 10.5 3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <svg viewBox="0 0 40 40" fill="none" class="mb-1 h-6 w-6 transition-transform" :class="satisfaction === '1' ? 'scale-110' : ''" aria-hidden="true">
                        <circle cx="20" cy="20" r="17" fill="#FECDD3" stroke="#E11D48" stroke-width="2" />
                        <path d="M11.5 14.5 16 16M28.5 14.5 24 16" stroke="#9F1239" stroke-width="1.8" stroke-linecap="round" />
                        <circle cx="14.5" cy="18.2" r="1.8" fill="#9F1239" />
                        <circle cx="25.5" cy="18.2" r="1.8" fill="#9F1239" />
                        <path d="M14.2 27.2c1.6-2.4 3.6-3.6 5.8-3.6s4.2 1.2 5.8 3.6" stroke="#E11D48" stroke-width="2.2" stroke-linecap="round" />
                    </svg>
                    <span class="text-[11px] font-semibold leading-tight">Tidak Puas</span>
                </label>

                {{-- Level 2: Puas (Colored Golden-Amber Smiling Vector Emoticon) --}}
                <label
                    class="relative flex cursor-pointer flex-col items-center justify-center rounded-xl border px-2.5 py-2.5 text-center transition-all"
                    :class="satisfaction === '2'
                        ? 'border-[#C5922E] bg-[#FBF5E6] text-[#9E701B] ring-3 ring-[#C5922E]/20'
                        : 'border-stone-200 bg-white text-stone-600 hover:border-amber-200 hover:bg-amber-50/40'"
                >
                    <input
                        type="radio"
                        name="satisfaction_score"
                        value="2"
                        x-model="satisfaction"
                        required
                        class="sr-only"
                    >
                    <span
                        x-show="satisfaction === '2'"
                        x-cloak
                        class="absolute top-1.5 right-1.5 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-[#C5922E] text-white"
                    >
                        <svg viewBox="0 0 20 20" fill="none" class="h-2.5 w-2.5" aria-hidden="true">
                            <path d="m4.5 10.5 3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <svg viewBox="0 0 40 40" fill="none" class="mb-1 h-6 w-6 transition-transform" :class="satisfaction === '2' ? 'scale-110' : ''" aria-hidden="true">
                        <circle cx="20" cy="20" r="17" fill="#FDE68A" stroke="#D97706" stroke-width="2" />
                        <circle cx="11.8" cy="21.5" r="1.8" fill="#F59E0B" opacity="0.45" />
                        <circle cx="28.2" cy="21.5" r="1.8" fill="#F59E0B" opacity="0.45" />
                        <circle cx="14.5" cy="17.2" r="1.9" fill="#92400E" />
                        <circle cx="25.5" cy="17.2" r="1.9" fill="#92400E" />
                        <path d="M13.8 23.2c1.7 2.4 3.8 3.6 6.2 3.6s4.5-1.2 6.2-3.6" stroke="#B45309" stroke-width="2.2" stroke-linecap="round" />
                    </svg>
                    <span class="text-[11px] font-semibold leading-tight">Puas</span>
                </label>

                {{-- Level 3: Sangat Puas (Colored Emerald Happy Vector Emoticon) --}}
                <label
                    class="relative flex cursor-pointer flex-col items-center justify-center rounded-xl border px-2.5 py-2.5 text-center transition-all"
                    :class="satisfaction === '3'
                        ? 'border-emerald-400 bg-emerald-50 text-emerald-700 ring-3 ring-emerald-500/15'
                        : 'border-stone-200 bg-white text-stone-600 hover:border-emerald-200 hover:bg-emerald-50/40'"
                >
                    <input
                        type="radio"
                        name="satisfaction_score"
                        value="3"
                        x-model="satisfaction"
                        required
                        class="sr-only"
                    >
                    <span
                        x-show="satisfaction === '3'"
                        x-cloak
                        class="absolute top-1.5 right-1.5 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-emerald-500 text-white"
                    >
                        <svg viewBox="0 0 20 20" fill="none" class="h-2.5 w-2.5" aria-hidden="true">
                            <path d="m4.5 10.5 3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <svg viewBox="0 0 40 40" fill="none" class="mb-1 h-6 w-6 transition-transform" :class="satisfaction === '3' ? 'scale-110' : ''" aria-hidden="true">
                        <circle cx="20" cy="20" r="17" fill="#A7F3D0" stroke="#059669" stroke-width="2" />
                        <path d="M11.8 17c1.1-2.1 3.1-2.1 4.2 0M24 17c1.1-2.1 3.1-2.1 4.2 0" stroke="#065F46" stroke-width="2.1" stroke-linecap="round" />
                        <circle cx="11.2" cy="21" r="1.8" fill="#34D399" />
                        <circle cx="28.8" cy="21" r="1.8" fill="#34D399" />
                        <path d="M13 22.3h14c-.4 4.2-3.3 6.7-7 6.7s-6.6-2.5-7-6.7Z" fill="#059669" />
                        <path d="M14.8 23.4h10.4" stroke="#FFFFFF" stroke-width="1.4" stroke-linecap="round" />
                    </svg>
                    <span class="text-[11px] font-semibold leading-tight">Sangat Puas</span>
                </label>
            </div>
        </div>

        {{-- 7. Catatan Tambahan (Roomier 2-row) --}}
        <div>
            <label for="additional_notes" class="mb-1 block text-[11px] font-medium text-stone-600">
                Catatan Tambahan <span class="font-normal text-stone-400">(Opsional)</span>
            </label>
            <textarea
                id="additional_notes"
                name="additional_notes"
                rows="2"
                maxlength="1000"
                placeholder="Saran atau komentar singkat untuk tim IT..."
                class="block h-16 w-full resize-none rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-xs leading-relaxed text-[#1C1917] outline-none transition placeholder:text-stone-400 hover:border-stone-300 focus:border-[#C5922E] focus:ring-3 focus:ring-[#C5922E]/10"
            >{{ old('additional_notes') }}</textarea>
        </div>

        <button
            type="submit"
            :disabled="submitting"
            class="flex h-[42px] w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#C5922E] text-[13px] font-semibold text-white shadow-sm shadow-[#9E701B]/15 transition hover:bg-[#AD7C22] focus:outline-none focus:ring-4 focus:ring-[#C5922E]/20 disabled:cursor-not-allowed disabled:opacity-60"
        >
            <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
            </svg>
            <span x-text="submitting ? 'Mengirim Feedback...' : 'Kirim Feedback'"></span>
            <svg x-show="!submitting" viewBox="0 0 24 24" fill="none" class="h-3.5 w-3.5" aria-hidden="true">
                <path
                    d="M5 12h14m-6-6 6 6-6 6"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>
        </button>

        <p class="pt-0.5 text-center text-[10px] text-stone-400">
            Data digunakan untuk evaluasi &amp; peningkatan kualitas layanan IT.
        </p>
    </form>
</div>
@endsection
