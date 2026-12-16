<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('redirects guests away from the admin change password endpoints', function (): void {
    $this->get(route('admin.password.edit'))
        ->assertRedirect(route('login'));

    $this->put(route('admin.password.update'), [
        'current_password' => 'OldPass123!',
        'password' => 'NewSecurePass123!',
        'password_confirmation' => 'NewSecurePass123!',
    ])->assertRedirect(route('login'));
});

it('displays the change password page for an authenticated admin', function (): void {
    $admin = User::factory()->create([
        'name' => 'Admin IT',
        'email' => 'admin.it@company.local',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.password.edit'))
        ->assertOk()
        ->assertSee('Ubah Password Akun')
        ->assertSee('admin.it@company.local')
        ->assertSee(route('admin.password.edit'));
});

it('validates required password fields on empty submission', function (): void {
    $admin = User::factory()->create([
        'password' => 'OldPass123!',
    ]);

    $this->actingAs($admin)
        ->from(route('admin.password.edit'))
        ->put(route('admin.password.update'), [])
        ->assertRedirect(route('admin.password.edit'))
        ->assertSessionHasErrors([
            'current_password' => 'Password saat ini wajib diisi.',
            'password' => 'Password baru wajib diisi.',
            'password_confirmation' => 'Konfirmasi password baru wajib diisi.',
        ]);
});

it('rejects password update when current password is incorrect', function (): void {
    $admin = User::factory()->create([
        'password' => 'OldPass123!',
    ]);

    $this->actingAs($admin)
        ->from(route('admin.password.edit'))
        ->put(route('admin.password.update'), [
            'current_password' => 'WrongPassword!',
            'password' => 'NewSecurePass123!',
            'password_confirmation' => 'NewSecurePass123!',
        ])
        ->assertRedirect(route('admin.password.edit'))
        ->assertSessionHasErrors([
            'current_password' => 'Password saat ini tidak sesuai.',
        ]);

    expect(Hash::check('OldPass123!', $admin->fresh()->password))->toBeTrue();
});

it('rejects invalid new passwords', function (array $payload, string $expectedMessage): void {
    $admin = User::factory()->create([
        'password' => 'OldPass123!',
    ]);

    $this->actingAs($admin)
        ->from(route('admin.password.edit'))
        ->put(route('admin.password.update'), $payload)
        ->assertRedirect(route('admin.password.edit'))
        ->assertSessionHasErrors([
            'password' => $expectedMessage,
        ]);

    expect(Hash::check('OldPass123!', $admin->fresh()->password))->toBeTrue();
})->with([
    'too short' => [
        [
            'current_password' => 'OldPass123!',
            'password' => 'short12',
            'password_confirmation' => 'short12',
        ],
        'Password baru minimal 8 karakter.',
    ],
    'confirmation mismatch' => [
        [
            'current_password' => 'OldPass123!',
            'password' => 'NewSecurePass123!',
            'password_confirmation' => 'DifferentPass123!',
        ],
        'Konfirmasi password baru tidak cocok.',
    ],
    'same as current password' => [
        [
            'current_password' => 'OldPass123!',
            'password' => 'OldPass123!',
            'password_confirmation' => 'OldPass123!',
        ],
        'Password baru harus berbeda dari password saat ini.',
    ],
]);

it('updates the admin password and allows subsequent login only with the new password', function (): void {
    $admin = User::factory()->create([
        'email' => 'admin.security@company.local',
        'password' => 'OldPass123!',
    ]);

    $this->actingAs($admin)
        ->from(route('admin.password.edit'))
        ->put(route('admin.password.update'), [
            'current_password' => 'OldPass123!',
            'password' => 'NewSecurePass123!',
            'password_confirmation' => 'NewSecurePass123!',
        ])
        ->assertRedirect(route('admin.password.edit'))
        ->assertSessionHas('success', 'Password akun berhasil diperbarui.');

    $admin->refresh();
    expect(Hash::check('NewSecurePass123!', $admin->password))->toBeTrue()
        ->and(Hash::check('OldPass123!', $admin->password))->toBeFalse();

    $this->assertAuthenticatedAs($admin);

    // Log out and verify old password fails while new password succeeds
    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();

    $this->from(route('login'))
        ->post(route('login.attempt'), [
            'email' => 'admin.security@company.local',
            'password' => 'OldPass123!',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->post(route('login.attempt'), [
        'email' => 'admin.security@company.local',
        'password' => 'NewSecurePass123!',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});
