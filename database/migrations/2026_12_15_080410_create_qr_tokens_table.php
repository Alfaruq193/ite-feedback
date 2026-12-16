<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_tokens', function (Blueprint $table): void {
            $table->id();
            $table->string('token', 64)->unique();
            $table->boolean('is_active')->default(true);
            $table->string('created_by', 100);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('revoked_at')->nullable();
        });

        DB::statement('CREATE UNIQUE INDEX idx_single_active_qr ON qr_tokens (is_active) WHERE is_active = TRUE');
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_tokens');
    }
};
