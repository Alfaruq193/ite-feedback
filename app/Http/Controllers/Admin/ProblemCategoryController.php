<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProblemCategoryRequest;
use App\Http\Requests\UpdateProblemCategoryRequest;
use App\Models\DeviceCategory;
use App\Models\ProblemCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProblemCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $selectedGroup = trim((string) $request->query('group_name', ''));
        $selectedDeviceId = (int) $request->integer('device_category_id', 0);

        $categories = ProblemCategory::query()
            ->with('deviceCategories:id,name')
            ->withCount(['feedbacks', 'verifiedFeedbacks'])
            ->when($selectedGroup !== '', function (Builder $query) use ($selectedGroup): void {
                $query->where('group_name', $selectedGroup);
            })
            ->when($selectedDeviceId > 0, function (Builder $query) use ($selectedDeviceId): void {
                $query->whereHas('deviceCategories', function (Builder $deviceQuery) use ($selectedDeviceId): void {
                    $deviceQuery->where('device_categories.id', $selectedDeviceId);
                });
            })
            ->orderBy('is_other')
            ->orderBy('group_name')
            ->orderBy('symptom_label')
            ->get();

        $groups = ProblemCategory::query()
            ->select('group_name')
            ->distinct()
            ->orderBy('group_name')
            ->pluck('group_name');

        $deviceCategories = DeviceCategory::query()
            ->where('is_other', false)
            ->orderBy('name')
            ->get(['id', 'name']);

        $standardGroups = ProblemCategory::query()
            ->where('is_other', false)
            ->select('group_name')
            ->distinct()
            ->orderBy('group_name')
            ->pluck('group_name')
            ->values();

        return view('admin.categories.index', [
            'categories' => $categories,
            'groups' => $groups,
            'selectedGroup' => $selectedGroup,
            'selectedDeviceId' => $selectedDeviceId,
            'deviceCategories' => $deviceCategories,
            'standardGroups' => $standardGroups,
        ]);
    }

    public function store(StoreProblemCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $category = ProblemCategory::query()->create([
            'group_name' => trim($validated['group_name']),
            'symptom_label' => trim($validated['symptom_label']),
            'is_self_solvable' => (bool) ($validated['is_self_solvable'] ?? false),
            'is_other' => false,
        ]);

        $category->deviceCategories()->sync($validated['device_category_ids'] ?? []);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori issue baru berhasil ditambahkan dan langsung tersinkron ke form QR.');
    }

    public function update(UpdateProblemCategoryRequest $request, ProblemCategory $category): RedirectResponse
    {
        $validated = $request->validated();

        if ($category->is_other) {
            $category->update([
                'symptom_label' => trim($validated['symptom_label']),
            ]);

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Label kategori sistem Lainnya berhasil diperbarui.');
        }

        $category->update([
            'group_name' => trim($validated['group_name']),
            'symptom_label' => trim($validated['symptom_label']),
            'is_self_solvable' => (bool) ($validated['is_self_solvable'] ?? false),
        ]);

        $category->deviceCategories()->sync($validated['device_category_ids'] ?? []);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori issue berhasil diperbarui.');
    }

    public function destroy(ProblemCategory $category): RedirectResponse
    {
        if ($category->is_other) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', "Kategori sistem 'Lainnya' tidak dapat dihapus.");
        }

        if ($category->feedbacks()->exists() || $category->verifiedFeedbacks()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah digunakan pada data feedback.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori issue berhasil dihapus.');
    }
}
