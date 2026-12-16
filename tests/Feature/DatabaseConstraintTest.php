<?php

use App\Models\QrToken;
use Illuminate\Database\QueryException;

it('enforces a single active qr token via postgresql partial unique index', function (): void {
    QrToken::factory()->create(['is_active' => true]);

    expect(fn () => QrToken::factory()->create(['is_active' => true]))
        ->toThrow(QueryException::class);
});

it('allows multiple revoked inactive qr tokens alongside one active token', function (): void {
    QrToken::factory()->create(['is_active' => true]);
    QrToken::factory()->revoked()->count(3)->create();

    expect(QrToken::query()->where('is_active', true)->count())->toBe(1)
        ->and(QrToken::query()->where('is_active', false)->count())->toBe(3);
});
