<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFeedbackRequest;
use App\Models\Department;
use App\Models\DeviceCategory;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use App\Models\QrToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicFeedbackController extends Controller
{
    public function create(Request $request): Response
    {
        $activeToken = $this->findActiveToken((string) $request->query('t', ''));

        if ($activeToken === null) {
            return response()
                ->view('feedback.expired', status: 410)
                ->withHeaders($this->noCacheHeaders());
        }

        $options = $this->buildFormOptionsPayload();

        return response()
            ->view('feedback.create', [
                'token' => $activeToken->token,
                'departments' => $options['departments'],
                'locations' => $options['locations'],
                'deviceCategories' => $options['devices'],
                'categoryItems' => $options['categories'],
                'otherCategoryId' => $options['otherCategoryId'],
            ])
            ->withHeaders($this->noCacheHeaders());
    }

    public function options(Request $request): JsonResponse
    {
        $activeToken = $this->findActiveToken((string) $request->query('t', ''));

        if ($activeToken === null) {
            return response()
                ->json([
                    'expired' => true,
                    'message' => 'Kode QR sudah kedaluwarsa. Silakan minta kode QR terbaru ke tim IT.',
                ], 410)
                ->withHeaders($this->noCacheHeaders());
        }

        return response()
            ->json($this->buildFormOptionsPayload())
            ->withHeaders($this->noCacheHeaders());
    }

    public function store(StoreFeedbackRequest $request): RedirectResponse|Response
    {
        $validated = $request->validated();

        $activeToken = $this->findActiveToken($validated['token']);

        if ($activeToken === null) {
            return response()
                ->view('feedback.expired', status: 410)
                ->withHeaders($this->noCacheHeaders());
        }

        $selectedCategory = ProblemCategory::query()->findOrFail($validated['problem_category_id']);

        ItFeedback::query()->create([
            'employee_name' => trim($validated['employee_name']),
            'department_id' => (int) $validated['department_id'],
            'location_id' => (int) $validated['location_id'],
            'device_type' => trim($validated['device_type']),
            'problem_category_id' => $selectedCategory->id,
            'other_problem_desc' => $selectedCategory->is_other
                ? trim((string) ($validated['other_problem_desc'] ?? ''))
                : null,
            'satisfaction_score' => (int) $validated['satisfaction_score'],
            'additional_notes' => filled($validated['additional_notes'] ?? null)
                ? trim((string) $validated['additional_notes'])
                : null,
            'qr_token_id' => $activeToken->id,
            'created_at' => now(),
        ]);

        return redirect()->route('feedback.thanks');
    }

    public function thanks(): View
    {
        return view('feedback.thanks');
    }

    private function findActiveToken(string $rawToken): ?QrToken
    {
        $tokenValue = trim($rawToken);

        if ($tokenValue === '') {
            return null;
        }

        return QrToken::query()
            ->active()
            ->where('token', $tokenValue)
            ->first();
    }

    /**
     * @return array{
     *     departments: list<array{id: int, name: string}>,
     *     locations: list<array{id: string, name: string}>,
     *     devices: list<array{id: string, name: string, is_other: bool}>,
     *     categories: list<array{id: string, group_name: string, symptom_label: string, is_other: bool, device_names: list<string>}>,
     *     otherCategoryId: string
     * }
     */
    private function buildFormOptionsPayload(): array
    {
        $departments = Department::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(static fn (Department $dept): array => [
                'id' => (int) $dept->id,
                'name' => $dept->name,
            ])
            ->values()
            ->all();

        $locations = Location::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(static fn (Location $location): array => [
                'id' => (string) $location->id,
                'name' => $location->name,
            ])
            ->values()
            ->all();

        $devices = DeviceCategory::query()
            ->orderBy('is_other')
            ->orderBy('name')
            ->get(['id', 'name', 'is_other'])
            ->map(static fn (DeviceCategory $device): array => [
                'id' => (string) $device->id,
                'name' => $device->name,
                'is_other' => (bool) $device->is_other,
            ])
            ->values()
            ->all();

        $categories = ProblemCategory::query()
            ->with('deviceCategories:id,name')
            ->orderBy('is_other')
            ->orderBy('group_name')
            ->orderBy('symptom_label')
            ->get(['id', 'group_name', 'symptom_label', 'is_other']);

        $otherCategory = $categories->firstWhere('is_other', true);

        if ($otherCategory === null) {
            $otherCategory = ProblemCategory::query()->create([
                'group_name' => 'Lainnya',
                'symptom_label' => 'Lainnya (Tidak Ada di Daftar)',
                'is_self_solvable' => false,
                'is_other' => true,
            ]);
            $otherCategory->setRelation('deviceCategories', collect());
            $categories->push($otherCategory);
        }

        $categoryItems = $categories
            ->map(static fn (ProblemCategory $category): array => [
                'id' => (string) $category->id,
                'group_name' => $category->group_name,
                'symptom_label' => $category->symptom_label,
                'is_other' => (bool) $category->is_other,
                'device_names' => $category->deviceCategories->pluck('name')->values()->all(),
            ])
            ->values()
            ->all();

        return [
            'departments' => $departments,
            'locations' => $locations,
            'devices' => $devices,
            'categories' => $categoryItems,
            'otherCategoryId' => (string) $otherCategory->id,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function noCacheHeaders(): array
    {
        return [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];
    }
}
