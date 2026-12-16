<?php

use App\Enums\DeviceType;
use App\Models\Department;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use App\Models\QrToken;
use App\Models\User;

it('redirects guests away from admin dashboard to login', function (): void {
    $this->get('/admin/dashboard')->assertRedirect(route('login'));
});

it('calculates dashboard analytics using COALESCE(verified_category_id, problem_category_id) after verification', function (): void {
    $admin = User::factory()->create();
    $token = QrToken::factory()->create(['is_active' => true]);
    $department = Department::factory()->create(['name' => 'Finance']);
    $location = Location::factory()->create(['name' => 'Head Office']);

    $otherCategory = ProblemCategory::factory()->other()->create();
    $selfSolvableCategory = ProblemCategory::factory()->selfSolvable()->create([
        'group_name' => 'Jaringan',
        'symptom_label' => 'WiFi Putus',
    ]);

    $feedbackA = ItFeedback::factory()->create([
        'employee_name' => 'Budi Santoso',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => DeviceType::Laptop->value,
        'problem_category_id' => $otherCategory->id,
        'other_problem_desc' => 'WiFi kantor mati terus',
        'verified_category_id' => null,
        'satisfaction_score' => 3,
        'qr_token_id' => $token->id,
    ]);

    $feedbackB = ItFeedback::factory()->create([
        'employee_name' => 'Nadia Kusuma',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => DeviceType::Laptop->value,
        'problem_category_id' => $otherCategory->id,
        'other_problem_desc' => 'Webcam tidak terbaca di Zoom',
        'verified_category_id' => null,
        'satisfaction_score' => 1,
        'qr_token_id' => $token->id,
    ]);

    // Before verification: 0% self-solving, 2 pending verification, 50% CSAT
    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('totalFeedback', 2)
        ->assertViewHas('csatPercentage', 50.0)
        ->assertViewHas('selfSolvingPercentage', 0.0)
        ->assertViewHas('pendingVerificationCount', 2);

    // Option A: Map feedbackA to existing self-solvable category
    $this->actingAs($admin)
        ->post(route('admin.feedbacks.verify', $feedbackA), [
            'mode' => 'existing',
            'verified_category_id' => $selfSolvableCategory->id,
        ])
        ->assertRedirect();

    $feedbackA->refresh();
    expect($feedbackA->problem_category_id)->toBe($otherCategory->id)
        ->and($feedbackA->verified_category_id)->toBe($selfSolvableCategory->id);

    // Option B: Create new self-solvable category inline for feedbackB
    $this->actingAs($admin)
        ->post(route('admin.feedbacks.verify', $feedbackB), [
            'mode' => 'new',
            'group_name' => 'Hardware',
            'symptom_label' => 'Webcam Tidak Terdeteksi',
            'is_self_solvable' => true,
        ])
        ->assertRedirect();

    $newCategory = ProblemCategory::query()->where('symptom_label', 'Webcam Tidak Terdeteksi')->first();
    expect($newCategory)->not->toBeNull()
        ->and($newCategory->is_self_solvable)->toBeTrue();

    // After verification: 100% self-solving via COALESCE, 0 pending verification
    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('selfSolvingPercentage', 100.0)
        ->assertViewHas('pendingVerificationCount', 0);

    // Newly created category immediately appears in public QR form dropdown
    $this->get('/feedback?t='.$token->token)
        ->assertOk()
        ->assertSee('Webcam Tidak Terdeteksi');
});
