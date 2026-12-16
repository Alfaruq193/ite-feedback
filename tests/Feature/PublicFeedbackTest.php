<?php

use App\Models\Department;
use App\Models\DeviceCategory;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use App\Models\QrToken;

it('shows expired message when qr token is missing, invalid, or revoked', function (): void {
    $revoked = QrToken::factory()->revoked()->create();

    $this->get('/feedback')
        ->assertStatus(410)
        ->assertSee('Kode QR sudah kedaluwarsa. Silakan minta kode QR terbaru ke tim IT.');

    $this->get('/feedback?t=non-existent-token')
        ->assertStatus(410)
        ->assertSee('Kode QR sudah kedaluwarsa. Silakan minta kode QR terbaru ke tim IT.');

    $this->get('/feedback?t='.$revoked->token)
        ->assertStatus(410)
        ->assertSee('Kode QR sudah kedaluwarsa. Silakan minta kode QR terbaru ke tim IT.');
});

it('renders the mobile feedback form with device dropdown first and accepts 10 rapid submissions from the same ip without rate limiting', function (): void {
    $token = QrToken::factory()->create(['is_active' => true]);
    $department = Department::factory()->create(['name' => 'Finance & Accounting']);
    $location = Location::factory()->create(['name' => 'Head Office']);
    $laptop = DeviceCategory::factory()->create(['name' => 'Laptop']);
    $category = ProblemCategory::factory()->selfSolvable()->create([
        'group_name' => 'Jaringan',
        'symptom_label' => 'WiFi Putus / Tidak Bisa Connect',
    ]);
    $category->deviceCategories()->sync([$laptop->id]);

    $response = $this->get('/feedback?t='.$token->token);
    $response->assertOk()
        ->assertSee('Feedback Perbaikan IT')
        ->assertSee('<select', false)
        ->assertSee('name="device_type"', false)
        ->assertSee('Laptop')
        ->assertSee('Head Office');

    // Ensure Tipe Device dropdown appears before Kendala / Masalah dropdown
    $html = $response->getContent();
    expect(strpos($html, 'name="device_type"'))->toBeLessThan(strpos($html, 'name="problem_category_id"'));

    for ($i = 1; $i <= 10; $i++) {
        $this->post('/feedback', [
            'token' => $token->token,
            'employee_name' => 'Karyawan '.$i,
            'department_id' => $department->id,
            'location_id' => $location->id,
            'device_type' => $laptop->name,
            'problem_category_id' => $category->id,
            'satisfaction_score' => 3,
            'additional_notes' => 'Cepat dan rapi #'.$i,
        ])->assertRedirect(route('feedback.thanks'));
    }

    expect(ItFeedback::query()->count())->toBe(10);
});

it('synchronizes issues with selected device while always allowing the Lainnya option', function (): void {
    $token = QrToken::factory()->create(['is_active' => true]);
    $department = Department::factory()->create();
    $location = Location::factory()->create();

    $cctv = DeviceCategory::factory()->create(['name' => 'CCTV']);
    $printer = DeviceCategory::factory()->create(['name' => 'Printer/Scanner']);

    $cctvIssue = ProblemCategory::factory()->create([
        'group_name' => 'Hardware',
        'symptom_label' => 'Kamera CCTV Offline',
    ]);
    $cctvIssue->deviceCategories()->sync([$cctv->id]);

    $printerIssue = ProblemCategory::factory()->create([
        'group_name' => 'Printer',
        'symptom_label' => 'Printer Macet / Paper Jam',
    ]);
    $printerIssue->deviceCategories()->sync([$printer->id]);

    $otherCategory = ProblemCategory::factory()->other()->create();

    // Mismatched issue (Printer issue for CCTV device) must fail validation
    $this->post('/feedback', [
        'token' => $token->token,
        'employee_name' => 'Andi',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => 'CCTV',
        'problem_category_id' => $printerIssue->id,
        'satisfaction_score' => 2,
    ])->assertSessionHasErrors('problem_category_id');

    // Matching issue for CCTV succeeds
    $this->post('/feedback', [
        'token' => $token->token,
        'employee_name' => 'Andi',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => 'CCTV',
        'problem_category_id' => $cctvIssue->id,
        'satisfaction_score' => 3,
    ])->assertRedirect(route('feedback.thanks'));

    // Lainnya (Other) is always accepted for any device when other_problem_desc is provided
    $this->post('/feedback', [
        'token' => $token->token,
        'employee_name' => 'Budi',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => 'CCTV',
        'problem_category_id' => $otherCategory->id,
        'other_problem_desc' => 'Lensa CCTV berembun di area gudang',
        'satisfaction_score' => 3,
    ])->assertRedirect(route('feedback.thanks'));

    expect(ItFeedback::query()->where('device_type', 'CCTV')->count())->toBe(2);
});

it('requires other_problem_desc only when the Lainnya category is selected', function (): void {
    $token = QrToken::factory()->create(['is_active' => true]);
    $department = Department::factory()->create();
    $location = Location::factory()->create();
    $laptop = DeviceCategory::factory()->create(['name' => 'Laptop']);
    $otherCategory = ProblemCategory::factory()->other()->create();
    $standardCategory = ProblemCategory::factory()->create();

    // Missing description for Lainnya must fail validation
    $this->post('/feedback', [
        'token' => $token->token,
        'employee_name' => 'Budi Santoso',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => $laptop->name,
        'problem_category_id' => $otherCategory->id,
        'other_problem_desc' => '',
        'satisfaction_score' => 3,
    ])->assertSessionHasErrors('other_problem_desc');

    // Filled description for Lainnya succeeds
    $this->post('/feedback', [
        'token' => $token->token,
        'employee_name' => 'Budi Santoso',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => $laptop->name,
        'problem_category_id' => $otherCategory->id,
        'other_problem_desc' => 'Keyboard tidak berfungsi',
        'satisfaction_score' => 3,
    ])->assertRedirect(route('feedback.thanks'));

    // Standard category clears stale other_problem_desc
    $this->post('/feedback', [
        'token' => $token->token,
        'employee_name' => 'Siti Aminah',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'device_type' => $laptop->name,
        'problem_category_id' => $standardCategory->id,
        'other_problem_desc' => 'Teks tidak relevan',
        'satisfaction_score' => 2,
    ])->assertRedirect(route('feedback.thanks'));

    $standardRecord = ItFeedback::query()->where('employee_name', 'Siti Aminah')->firstOrFail();
    expect($standardRecord->other_problem_desc)->toBeNull();
});

it('serves live non-cached master data options on feedback form and options endpoint', function (): void {
    $token = QrToken::factory()->create(['is_active' => true]);
    $department = Department::factory()->create(['name' => 'Mining']);
    $location = Location::factory()->create(['name' => 'Banua 1']);
    $device = DeviceCategory::factory()->create(['name' => 'Laptop']);
    $issue = ProblemCategory::factory()->create([
        'group_name' => 'Hardware',
        'symptom_label' => 'Baterai Cepat Habis',
    ]);
    $issue->deviceCategories()->sync([$device->id]);

    $this->get('/feedback?t='.$token->token)
        ->assertOk()
        ->assertHeader('cache-control', 'max-age=0, must-revalidate, no-cache, no-store, private');

    $this->getJson('/feedback/options?t='.$token->token)
        ->assertOk()
        ->assertJsonFragment(['name' => 'Mining'])
        ->assertJsonFragment(['name' => 'Banua 1'])
        ->assertJsonFragment(['name' => 'Laptop'])
        ->assertJsonFragment(['symptom_label' => 'Baterai Cepat Habis']);

    // Mutate master data: add, rename, delete
    $location->update(['name' => 'Banua 1 Utama']);
    Location::factory()->create(['name' => 'UG']);
    $department->delete();

    $this->getJson('/feedback/options?t='.$token->token)
        ->assertOk()
        ->assertJsonFragment(['name' => 'Banua 1 Utama'])
        ->assertJsonFragment(['name' => 'UG'])
        ->assertJsonMissing(['name' => 'Mining']);

    // Revoking QR token returns 410 on options endpoint
    $token->update(['is_active' => false, 'revoked_at' => now()]);
    $this->getJson('/feedback/options?t='.$token->token)->assertStatus(410);
});
