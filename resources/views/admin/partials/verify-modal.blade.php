{{-- Shared Alpine Modal for Verifikasi (Map Existing Category or Create New Category) --}}
<div
    x-show="verifyModalOpen"
    x-cloak
    @keydown.escape.window="verifyModalOpen = false"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
>
    <div
        @click.outside="verifyModalOpen = false"
        class="w-full max-w-lg rounded-sm border border-[#E1DFDD] bg-white"
    >
        <div class="flex items-center justify-between border-b border-[#E1DFDD] bg-[#F8F9FA] px-4 py-3">
            <div>
                <h3 class="text-sm font-bold text-[#252423]">
                    Verifikasi Kategori Kendala <span class="text-[#005A9E]" x-text="verifyTarget.ticket"></span>
                </h3>
                <p class="text-[11px] text-[#605E5C]">
                    <span x-text="verifyTarget.employee"></span> &bull; <span x-text="verifyTarget.device"></span>
                </p>
            </div>
            <button
                type="button"
                @click="verifyModalOpen = false"
                class="text-lg leading-none text-[#605E5C] hover:text-[#252423]"
                aria-label="Tutup"
            >
                &times;
            </button>
        </div>

        <form method="POST" :action="verifyTarget.action" class="space-y-4 p-4">
            @csrf

            <div class="rounded-sm border border-[#F3D5C5] bg-[#FFF8F5] p-3">
                <p class="text-[11px] font-semibold text-[#E66C37] uppercase">Deskripsi Kendala dari Karyawan</p>
                <p class="mt-1 text-xs leading-relaxed text-[#252423]" x-text="verifyTarget.otherDesc || 'Tidak ada deskripsi tambahan.'"></p>
                <template x-if="verifyTarget.notes">
                    <p class="mt-2 border-t border-[#F3D5C5] pt-2 text-[11px] text-[#605E5C]">
                        <span class="font-semibold">Catatan:</span>
                        <span x-text="verifyTarget.notes"></span>
                    </p>
                </template>
            </div>

            {{-- Mode Switcher --}}
            <div class="grid grid-cols-2 gap-2">
                <button
                    type="button"
                    @click="verifyMode = 'existing'"
                    class="rounded-sm border px-3 py-2 text-xs font-semibold transition-colors"
                    :class="verifyMode === 'existing'
                        ? 'border-[#005A9E] bg-[#EFF6FC] text-[#005A9E]'
                        : 'border-[#E1DFDD] bg-white text-[#605E5C] hover:bg-[#F8F9FA]'"
                >
                    A. Petakan ke Kategori Ada
                </button>
                <button
                    type="button"
                    @click="verifyMode = 'new'"
                    class="rounded-sm border px-3 py-2 text-xs font-semibold transition-colors"
                    :class="verifyMode === 'new'
                        ? 'border-[#005A9E] bg-[#EFF6FC] text-[#005A9E]'
                        : 'border-[#E1DFDD] bg-white text-[#605E5C] hover:bg-[#F8F9FA]'"
                >
                    B. Buat Kategori Baru
                </button>
            </div>

            <input type="hidden" name="mode" :value="verifyMode">

            {{-- Option A: Map to Existing --}}
            <div x-show="verifyMode === 'existing'" class="space-y-2">
                <label for="verify_existing_category" class="block text-xs font-semibold text-[#252423]">
                    Pilih Kategori Issue Baku <span class="text-[#A4262C]">*</span>
                </label>
                <select
                    id="verify_existing_category"
                    name="verified_category_id"
                    x-model="verifyTarget.verifiedCategoryId"
                    :required="verifyMode === 'existing'"
                    class="block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($verifiableCategories as $groupName => $items)
                        <optgroup label="{{ $groupName }}">
                            @foreach ($items as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->symptom_label }} {{ $category->is_self_solvable ? '(Self-Solvable)' : '' }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <p class="text-[11px] text-[#605E5C]">
                    Pilihan asli karyawan tetap tersimpan, namun seluruh grafik analitik langsung memakai kategori terverifikasi ini.
                </p>
            </div>

            {{-- Option B: Create New Category Inline --}}
            <div x-show="verifyMode === 'new'" x-cloak class="space-y-3">
                <div>
                    <label for="verify_new_group" class="block text-xs font-semibold text-[#252423]">
                        Grup Kategori <span class="text-[#A4262C]">*</span>
                    </label>
                    <input
                        id="verify_new_group"
                        name="group_name"
                        type="text"
                        list="standard-category-groups"
                        maxlength="50"
                        :required="verifyMode === 'new'"
                        placeholder="Contoh: Hardware, Jaringan, Software"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                    <datalist id="standard-category-groups">
                        @foreach ($standardGroups as $group)
                            <option value="{{ $group }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label for="verify_new_symptom" class="block text-xs font-semibold text-[#252423]">
                        Label Gejala Baru <span class="text-[#A4262C]">*</span>
                    </label>
                    <input
                        id="verify_new_symptom"
                        name="symptom_label"
                        type="text"
                        maxlength="150"
                        :required="verifyMode === 'new'"
                        placeholder="Contoh: Webcam Laptop Tidak Terdeteksi"
                        class="mt-1 block w-full rounded-sm border border-[#E1DFDD] bg-white px-3 py-2 text-xs text-[#252423] focus:border-[#005A9E] focus:outline-none"
                    >
                </div>

                @if (isset($selectableDevices) && $selectableDevices->isNotEmpty())
                    <div>
                        <p class="block text-xs font-semibold text-[#252423]">Tipe Device Terkait</p>
                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                            @foreach ($selectableDevices as $device)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-sm border border-[#E1DFDD] bg-[#FAF9F8] px-2.5 py-1 text-xs text-[#252423]">
                                    <input
                                        type="checkbox"
                                        name="device_category_ids[]"
                                        value="{{ $device->id }}"
                                        x-model="verifyDeviceIds"
                                        class="rounded-sm border-[#E1DFDD] text-[#005A9E] focus:ring-0"
                                    >
                                    <span>{{ $device->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <label class="flex items-center gap-2 text-xs text-[#252423]">
                    <input
                        type="checkbox"
                        name="is_self_solvable"
                        value="1"
                        class="rounded-sm border-[#E1DFDD] text-[#005A9E] focus:ring-0"
                    >
                    <span>Tandai sebagai <strong>Self-Solvable</strong> (berpotensi diselesaikan mandiri oleh user)</span>
                </label>
                <p class="text-[11px] text-[#605E5C]">
                    Kategori baru otomatis ditambahkan ke dropdown form QR karyawan dan langsung ditetapkan pada feedback ini.
                </p>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-[#E1DFDD] pt-3">
                <button
                    type="button"
                    @click="verifyModalOpen = false"
                    class="rounded-sm border border-[#E1DFDD] bg-white px-3 py-1.5 text-xs font-medium text-[#252423] hover:bg-[#F3F2F1]"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="rounded-sm bg-[#1B2A4A] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#12239E]"
                >
                    Simpan Verifikasi
                </button>
            </div>
        </form>
    </div>
</div>
