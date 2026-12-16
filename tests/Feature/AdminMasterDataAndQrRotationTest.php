<?php

use App\Models\Department;
use App\Models\DeviceCategory;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use App\Models\QrToken;
use App\Models\User;

it('manages categories, departments, and locations while blocking deletion of the system Lainnya category', function (): void {
    $admin = User::factory()->create();
    $otherCategory = ProblemCategory::factory()->other()->create();

    $this->actingAs($admin)->get(route('admin.devices.index'))->assertOk()->assertSee('Kategori Device');
    $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk()->assertSee('Kategori Issue');
    $this->actingAs($admin)->get(route('admin.master-data.index'))->assertOk()->assertSee('Master Data');
    $this->actingAs($admin)->get(route('admin.qr.index'))->assertOk()->assertSee('Manajemen QR Code');

    // Device Category CRUD + rename cascade + protect system Lainnya device
    $otherDevice = DeviceCategory::factory()->other()->create();

    $this->actingAs($admin)
        ->delete(route('admin.devices.destroy', $otherDevice))
        ->assertRedirect(route('admin.devices.index'))
        ->assertSessionHas('error');

    $this->actingAs($admin)
        ->post(route('admin.devices.store'), ['name' => 'Projector'])
        ->assertRedirect(route('admin.devices.index'));

    $projector = DeviceCategory::query()->where('name', 'Projector')->firstOrFail();
    $feedbackForProjector = ItFeedback::factory()->create([
        'device_type' => 'Projector',
        'problem_category_id' => $otherCategory->id,
        'qr_token_id' => QrToken::query()->active()->value('id'),
    ]);

    $this->actingAs($admin)
        ->put(route('admin.devices.update', $projector), ['name' => 'Projector Ruang Meeting'])
        ->assertRedirect(route('admin.devices.index'));

    expect($projector->fresh()->name)->toBe('Projector Ruang Meeting')
        ->and($feedbackForProjector->fresh()->device_type)->toBe('Projector Ruang Meeting');

    // Cannot delete device already referenced by feedbacks
    $this->actingAs($admin)
        ->delete(route('admin.devices.destroy', $projector))
        ->assertRedirect(route('admin.devices.index'))
        ->assertSessionHas('error');

    // Create unused device and delete it cleanly
    $this->actingAs($admin)
        ->post(route('admin.devices.store'), ['name' => 'Radio HT'])
        ->assertRedirect(route('admin.devices.index'));
    $radio = DeviceCategory::query()->where('name', 'Radio HT')->firstOrFail();
    $this->actingAs($admin)
        ->delete(route('admin.devices.destroy', $radio))
        ->assertRedirect(route('admin.devices.index'));
    expect(DeviceCategory::query()->whereKey($radio->id)->exists())->toBeFalse();

    // Prevent deleting is_other = true
    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $otherCategory))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('error');

    expect(ProblemCategory::query()->whereKey($otherCategory->id)->exists())->toBeTrue();

    // Create, update, delete standard category linked to device
    $this->actingAs($admin)
        ->post(route('admin.categories.store'), [
            'group_name' => 'Software',
            'symptom_label' => 'Microsoft Excel Crash',
            'is_self_solvable' => true,
            'device_category_ids' => [$projector->id],
        ])
        ->assertRedirect(route('admin.categories.index'));

    $createdCategory = ProblemCategory::query()->with('deviceCategories')->where('symptom_label', 'Microsoft Excel Crash')->firstOrFail();
    expect($createdCategory->is_self_solvable)->toBeTrue()
        ->and($createdCategory->deviceCategories->pluck('id')->all())->toBe([$projector->id]);

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $createdCategory))
        ->assertRedirect(route('admin.categories.index'));

    expect(ProblemCategory::query()->whereKey($createdCategory->id)->exists())->toBeFalse();

    // Department CRUD
    $this->actingAs($admin)
        ->post(route('admin.departments.store'), ['name' => 'Legal'])
        ->assertRedirect(route('admin.master-data.index'));

    $department = Department::query()->where('name', 'Legal')->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.departments.update', $department), ['name' => 'Legal & Compliance'])
        ->assertRedirect(route('admin.master-data.index'));

    expect($department->fresh()->name)->toBe('Legal & Compliance');

    $this->actingAs($admin)
        ->delete(route('admin.departments.destroy', $department))
        ->assertRedirect(route('admin.master-data.index'));

    // Location CRUD
    $this->actingAs($admin)
        ->post(route('admin.locations.store'), ['name' => 'Cabang Bandung'])
        ->assertRedirect(route('admin.master-data.index'));

    $location = Location::query()->where('name', 'Cabang Bandung')->firstOrFail();

    $this->actingAs($admin)
        ->delete(route('admin.locations.destroy', $location))
        ->assertRedirect(route('admin.master-data.index'));

    expect(Location::query()->whereKey($location->id)->exists())->toBeFalse();
});

it('rotates active qr token atomically and serves svg and png downloads', function (): void {
    $admin = User::factory()->create(['name' => 'Admin IT']);
    $oldToken = QrToken::factory()->create(['is_active' => true]);

    // Download SVG
    $svgResponse = $this->actingAs($admin)
        ->get(route('admin.qr.download', ['format' => 'svg']));
    $svgResponse->assertOk()
        ->assertHeader('content-type', 'image/svg+xml; charset=UTF-8');
    expect($svgResponse->getContent())->toContain('<svg');

    // Download PNG
    $pngResponse = $this->actingAs($admin)
        ->get(route('admin.qr.download', ['format' => 'png']));
    $pngResponse->assertOk()
        ->assertHeader('content-type', 'image/png');
    expect(substr($pngResponse->getContent(), 0, 8))->toBe("\x89PNG\r\n\x1a\n");

    // Print view
    $this->actingAs($admin)
        ->get(route('admin.qr.print'))
        ->assertOk()
        ->assertSee('Feedback Pasca-Perbaikan IT');

    // Rotate QR token
    $this->actingAs($admin)
        ->post(route('admin.qr.rotate'))
        ->assertRedirect(route('admin.qr.index'));

    $oldToken->refresh();
    $newToken = QrToken::query()->active()->firstOrFail();

    expect($oldToken->is_active)->toBeFalse()
        ->and($oldToken->revoked_at)->not->toBeNull()
        ->and($newToken->id)->not->toBe($oldToken->id)
        ->and(strlen($newToken->token))->toBe(40);

    // Old QR immediately stops working; new QR works
    $this->get('/feedback?t='.$oldToken->token)->assertStatus(410);
    $this->get('/feedback?t='.$newToken->token)->assertOk();
});
