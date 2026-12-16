<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyFeedbackRequest;
use App\Models\ItFeedback;
use App\Models\ProblemCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class FeedbackVerificationController extends Controller
{
    public function store(VerifyFeedbackRequest $request, ItFeedback $feedback): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $feedback): void {
            if ($validated['mode'] === 'new') {
                $category = ProblemCategory::query()->create([
                    'group_name' => trim((string) $validated['group_name']),
                    'symptom_label' => trim((string) $validated['symptom_label']),
                    'is_self_solvable' => (bool) ($validated['is_self_solvable'] ?? false),
                    'is_other' => false,
                ]);

                $category->deviceCategories()->sync($validated['device_category_ids'] ?? []);

                $feedback->update([
                    'verified_category_id' => $category->id,
                ]);

                return;
            }

            $feedback->update([
                'verified_category_id' => (int) $validated['verified_category_id'],
            ]);
        });

        return back()->with('success', 'Kategori feedback '.$feedback->ticketCode().' berhasil diverifikasi.');
    }
}
