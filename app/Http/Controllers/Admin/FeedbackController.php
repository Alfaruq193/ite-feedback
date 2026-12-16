<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SatisfactionScore;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DeviceCategory;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search',
            'date_from',
            'date_to',
            'department_id',
            'location_id',
            'device_type',
            'category_id',
            'satisfaction_score',
            'verification_status',
        ]);

        $perPage = (int) $request->integer('per_page', 25);

        if (! in_array($perPage, [25, 50, 100], true)) {
            $perPage = 25;
        }

        $feedbacks = ItFeedback::query()
            ->with(['department', 'location', 'problemCategory', 'verifiedCategory', 'qrToken'])
            ->applyFilters($filters)
            ->orderByDesc('it_feedbacks.created_at')
            ->orderByDesc('it_feedbacks.id')
            ->paginate($perPage)
            ->withQueryString();

        $departments = Department::query()->orderBy('name')->get(['id', 'name']);
        $locations = Location::query()->orderBy('name')->get(['id', 'name']);
        $deviceNames = DeviceCategory::query()
            ->orderBy('is_other')
            ->orderBy('name')
            ->pluck('name')
            ->merge(
                ItFeedback::query()
                    ->select('device_type')
                    ->distinct()
                    ->pluck('device_type'),
            )
            ->filter()
            ->unique()
            ->values();
        $selectableDevices = DeviceCategory::query()
            ->where('is_other', false)
            ->orderBy('name')
            ->get(['id', 'name']);
        $allCategories = ProblemCategory::query()
            ->orderBy('is_other')
            ->orderBy('group_name')
            ->orderBy('symptom_label')
            ->get(['id', 'group_name', 'symptom_label', 'is_self_solvable', 'is_other']);

        $verifiableCategories = $allCategories
            ->where('is_other', false)
            ->groupBy('group_name');
        $standardGroups = $allCategories
            ->where('is_other', false)
            ->pluck('group_name')
            ->unique()
            ->sort()
            ->values();

        return view('admin.feedbacks.index', [
            'feedbacks' => $feedbacks,
            'filters' => $filters,
            'perPage' => $perPage,
            'departments' => $departments,
            'locations' => $locations,
            'allCategories' => $allCategories->groupBy('group_name'),
            'verifiableCategories' => $verifiableCategories,
            'deviceNames' => $deviceNames,
            'selectableDevices' => $selectableDevices,
            'satisfactionScores' => SatisfactionScore::cases(),
            'standardGroups' => $standardGroups,
        ]);
    }
}
