<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;

class LocationController extends Controller
{
    public function store(StoreLocationRequest $request): RedirectResponse
    {
        Location::query()->create([
            'name' => trim($request->validated('name')),
        ]);

        return redirect()
            ->route('admin.master-data.index')
            ->with('success', 'Lokasi baru berhasil ditambahkan.');
    }

    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        $location->update([
            'name' => trim($request->validated('name')),
        ]);

        return redirect()
            ->route('admin.master-data.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->feedbacks()->exists()) {
            return redirect()
                ->route('admin.master-data.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih memiliki data feedback.');
        }

        $location->delete();

        return redirect()
            ->route('admin.master-data.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
