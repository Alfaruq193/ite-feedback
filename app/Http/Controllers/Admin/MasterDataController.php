<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DeviceCategory;
use App\Models\Location;
use App\Models\ProblemCategory;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function __invoke(): View
    {
        $departments = Department::query()
            ->withCount('feedbacks')
            ->orderBy('name')
            ->get();

        $locations = Location::query()
            ->withCount('feedbacks')
            ->orderBy('name')
            ->get();

        $deviceCount = DeviceCategory::query()->count();
        $categoryCount = ProblemCategory::query()->count();

        return view('admin.master-data.index', [
            'departments' => $departments,
            'locations' => $locations,
            'deviceCount' => $deviceCount,
            'categoryCount' => $categoryCount,
        ]);
    }
}
