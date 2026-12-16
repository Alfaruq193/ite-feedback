<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeviceCategoryRequest;
use App\Http\Requests\UpdateDeviceCategoryRequest;
use App\Models\DeviceCategory;
use App\Models\ItFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeviceCategoryController extends Controller
{
    public function index(): View
    {
        $devices = DeviceCategory::query()
            ->withCount(['problemCategories', 'feedbacks'])
            ->orderBy('is_other')
            ->orderBy('name')
            ->get();

        return view('admin.devices.index', [
            'devices' => $devices,
        ]);
    }

    public function store(StoreDeviceCategoryRequest $request): RedirectResponse
    {
        DeviceCategory::query()->create([
            'name' => trim($request->validated('name')),
            'is_other' => false,
        ]);

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'Kategori device baru berhasil ditambahkan dan langsung muncul di form QR.');
    }

    public function update(UpdateDeviceCategoryRequest $request, DeviceCategory $device): RedirectResponse
    {
        $newName = trim($request->validated('name'));

        DB::transaction(function () use ($device, $newName): void {
            $oldName = $device->name;

            $device->update([
                'name' => $newName,
            ]);

            if ($oldName !== $newName) {
                ItFeedback::query()
                    ->where('device_type', $oldName)
                    ->update(['device_type' => $newName]);
            }
        });

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'Kategori device berhasil diperbarui.');
    }

    public function destroy(DeviceCategory $device): RedirectResponse
    {
        if ($device->is_other) {
            return redirect()
                ->route('admin.devices.index')
                ->with('error', "Kategori device sistem 'Lainnya' tidak dapat dihapus.");
        }

        if ($device->feedbacks()->exists()) {
            return redirect()
                ->route('admin.devices.index')
                ->with('error', 'Kategori device tidak dapat dihapus karena sudah digunakan pada data feedback.');
        }

        $device->delete();

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'Kategori device berhasil dihapus.');
    }
}
