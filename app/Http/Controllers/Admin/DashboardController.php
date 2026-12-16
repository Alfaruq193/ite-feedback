<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DeviceCategory;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'date_from',
            'date_to',
            'department_id',
            'location_id',
            'device_type',
        ]);

        $baseQuery = ItFeedback::query()->applyFilters($filters);

        $totalFeedback = (clone $baseQuery)->count();
        $todayCount = (clone $baseQuery)
            ->where('it_feedbacks.created_at', '>=', now()->startOfDay())
            ->count();

        $satisfiedCount = (clone $baseQuery)
            ->where('it_feedbacks.satisfaction_score', '>=', 2)
            ->count();
        $csatPercentage = $totalFeedback > 0
            ? round(($satisfiedCount / $totalFeedback) * 100, 1)
            : 0.0;

        $selfSolvableCount = (clone $baseQuery)
            ->join('problem_categories as eff_cat', function ($join): void {
                $join->on('eff_cat.id', '=', DB::raw('COALESCE(it_feedbacks.verified_category_id, it_feedbacks.problem_category_id)'));
            })
            ->where('eff_cat.is_self_solvable', true)
            ->count();
        $selfSolvingPercentage = $totalFeedback > 0
            ? round(($selfSolvableCount / $totalFeedback) * 100, 1)
            : 0.0;

        $pendingVerificationCount = (clone $baseQuery)
            ->whereNull('it_feedbacks.verified_category_id')
            ->whereHas('problemCategory', function (Builder $query): void {
                $query->where('is_other', true);
            })
            ->count();

        $topIssues = (clone $baseQuery)
            ->join('problem_categories as eff_cat', function ($join): void {
                $join->on('eff_cat.id', '=', DB::raw('COALESCE(it_feedbacks.verified_category_id, it_feedbacks.problem_category_id)'));
            })
            ->selectRaw('eff_cat.symptom_label, eff_cat.is_other, COUNT(*) as total')
            ->groupBy('eff_cat.id', 'eff_cat.symptom_label', 'eff_cat.is_other')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(fn ($row): array => [
                'label' => $row->symptom_label,
                'total' => (int) $row->total,
                'is_other' => (bool) $row->is_other,
            ])
            ->values();

        $departmentDistribution = (clone $baseQuery)
            ->join('departments', 'departments.id', '=', 'it_feedbacks.department_id')
            ->selectRaw('departments.name, COUNT(*) as total')
            ->groupBy('departments.id', 'departments.name')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row): array => [
                'label' => $row->name,
                'total' => (int) $row->total,
                'percentage' => $totalFeedback > 0 ? round(((int) $row->total / $totalFeedback) * 100, 1) : 0.0,
            ])
            ->values();

        $timezone = config('app.timezone', 'Asia/Jakarta');
        $dailyTrendRows = (clone $baseQuery)
            ->selectRaw('DATE(it_feedbacks.created_at AT TIME ZONE ?) as report_date, COUNT(*) as total', [$timezone])
            ->groupBy('report_date')
            ->orderBy('report_date')
            ->get();

        $dailyTrend = $dailyTrendRows->map(fn ($row): array => [
            'label' => Carbon::parse($row->report_date)->format('d M'),
            'total' => (int) $row->total,
        ])->values();

        $recentFeedbacks = (clone $baseQuery)
            ->with(['department', 'location', 'problemCategory', 'verifiedCategory'])
            ->orderByDesc('it_feedbacks.created_at')
            ->orderByDesc('it_feedbacks.id')
            ->limit(10)
            ->get();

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
        $verifiableCategories = ProblemCategory::query()
            ->where('is_other', false)
            ->orderBy('group_name')
            ->orderBy('symptom_label')
            ->get(['id', 'group_name', 'symptom_label', 'is_self_solvable'])
            ->groupBy('group_name');
        $standardGroups = ProblemCategory::query()
            ->where('is_other', false)
            ->select('group_name')
            ->distinct()
            ->orderBy('group_name')
            ->pluck('group_name')
            ->values();

        return view('admin.dashboard', [
            'filters' => $filters,
            'totalFeedback' => $totalFeedback,
            'todayCount' => $todayCount,
            'satisfiedCount' => $satisfiedCount,
            'csatPercentage' => $csatPercentage,
            'selfSolvableCount' => $selfSolvableCount,
            'selfSolvingPercentage' => $selfSolvingPercentage,
            'pendingVerificationCount' => $pendingVerificationCount,
            'topIssues' => $topIssues,
            'departmentDistribution' => $departmentDistribution,
            'dailyTrend' => $dailyTrend,
            'recentFeedbacks' => $recentFeedbacks,
            'departments' => $departments,
            'locations' => $locations,
            'deviceNames' => $deviceNames,
            'selectableDevices' => $selectableDevices,
            'verifiableCategories' => $verifiableCategories,
            'standardGroups' => $standardGroups,
        ]);
    }
}
