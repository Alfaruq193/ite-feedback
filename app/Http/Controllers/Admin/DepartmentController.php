<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;

class DepartmentController extends Controller
{
    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        Department::query()->create([
            'name' => trim($request->validated('name')),
        ]);

        return redirect()
            ->route('admin.master-data.index')
            ->with('success', 'Departemen baru berhasil ditambahkan.');
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update([
            'name' => trim($request->validated('name')),
        ]);

        return redirect()
            ->route('admin.master-data.index')
            ->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        if ($department->feedbacks()->exists()) {
            return redirect()
                ->route('admin.master-data.index')
                ->with('error', 'Departemen tidak dapat dihapus karena masih memiliki data feedback.');
        }

        $department->delete();

        return redirect()
            ->route('admin.master-data.index')
            ->with('success', 'Departemen berhasil dihapus.');
    }
}
