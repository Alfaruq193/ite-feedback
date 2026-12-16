<?php

use App\Enums\DeviceType;
use App\Models\Department;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use App\Models\QrToken;
use App\Models\User;

it('paginates archive records and supports case-insensitive postgresql ILIKE search across name, other desc, and notes', function (): void {
    $admin = User::factory()->create();
    $token = QrToken::factory()->create(['is_active' => true]);
    $department = Department::factory()->create();
    $location = Location::factory()->create();
    $category = ProblemCategory::factory()->create();
    $otherCategory = ProblemCategory::factory()->other()->create();

    ItFeedback::factory()->count(26)->create([
        'department_id' => $department->id,
        'location_id' => $location->id,
        'problem_category_id' => $category->id,
        'qr_token_id' => $token->id,
    ]);

    ItFeedback::factory()->create([
        'employee_name' => 'Zulkarnaen Pratama',
        'department_id' => $department->id,
        'location_id' => $location->id,
        'problem_category_id' => $otherCategory->id,
        'other_problem_desc' => 'Docking HDMI Berkedip Parah',
        'additional_notes' => 'Butuh Kabel Adapter Baru',
        'qr_token_id' => $token->id,
    ]);

    // Default server-side pagination = 25 per page
    $this->actingAs($admin)
        ->get(route('admin.feedbacks.index'))
        ->assertOk()
        ->assertViewHas('feedbacks', fn ($paginator): bool => $paginator->perPage() === 25 && $paginator->total() === 27);

    // ILIKE search by employee_name (lowercase)
    $this->actingAs($admin)
        ->get(route('admin.feedbacks.index', ['search' => 'zulkarnaen']))
        ->assertOk()
        ->assertSee('Zulkarnaen Pratama')
        ->assertViewHas('feedbacks', fn ($paginator): bool => $paginator->total() === 1);

    // ILIKE search by other_problem_desc (uppercase)
    $this->actingAs($admin)
        ->get(route('admin.feedbacks.index', ['search' => 'DOCKING HDMI']))
        ->assertOk()
        ->assertViewHas('feedbacks', fn ($paginator): bool => $paginator->total() === 1);

    // ILIKE search by additional_notes
    $this->actingAs($admin)
        ->get(route('admin.feedbacks.index', ['search' => 'adapter baru']))
        ->assertOk()
        ->assertViewHas('feedbacks', fn ($paginator): bool => $paginator->total() === 1);

    // Verification status filter = needs_review
    $this->actingAs($admin)
        ->get(route('admin.feedbacks.index', ['verification_status' => 'needs_review']))
        ->assertOk()
        ->assertViewHas('feedbacks', fn ($paginator): bool => $paginator->total() === 1);
});

it('streams filtered utf-8 bom csv export with all 15 required columns', function (): void {
    $admin = User::factory()->create();
    $token = QrToken::factory()->create(['is_active' => true]);
    $finance = Department::factory()->create(['name' => 'Finance']);
    $hrd = Department::factory()->create(['name' => 'HRD']);
    $location = Location::factory()->create(['name' => 'Head Office']);
    $otherCategory = ProblemCategory::factory()->other()->create();
    $verifiedCategory = ProblemCategory::factory()->selfSolvable()->create([
        'group_name' => 'Jaringan',
        'symptom_label' => 'WiFi Putus',
    ]);

    ItFeedback::factory()->create([
        'employee_name' => 'Budi Finance',
        'department_id' => $finance->id,
        'location_id' => $location->id,
        'device_type' => DeviceType::Laptop->value,
        'problem_category_id' => $otherCategory->id,
        'other_problem_desc' => 'Internet lambat di ruang finance',
        'verified_category_id' => $verifiedCategory->id,
        'satisfaction_score' => 3,
        'additional_notes' => 'Mantap',
        'qr_token_id' => $token->id,
    ]);

    ItFeedback::factory()->create([
        'employee_name' => 'Siti HRD',
        'department_id' => $hrd->id,
        'location_id' => $location->id,
        'device_type' => DeviceType::PcDesktop->value,
        'problem_category_id' => $verifiedCategory->id,
        'satisfaction_score' => 2,
        'qr_token_id' => $token->id,
    ]);

    $response = $this->actingAs($admin)
        ->get(route('admin.export', ['department_id' => $finance->id]));

    $response->assertOk();
    $content = $response->streamedContent();

    expect(str_starts_with($content, "\xEF\xBB\xBF"))->toBeTrue()
        ->and($content)->toContain('ID,Waktu,"Nama Karyawan",Departemen,Lokasi,"Jenis Device","Kategori Asli User","Deskripsi Lainnya","Kategori Terverifikasi","Kategori Final","Self Solvable (Ya/Tidak)","Skor Kepuasan","Label Kepuasan","Catatan Tambahan","QR Token ID"')
        ->and($content)->toContain('Budi Finance')
        ->and($content)->toContain('WiFi Putus')
        ->and($content)->toContain('Sangat Puas')
        ->and($content)->not->toContain('Siti HRD');
});
