<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_category_problem_category', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('device_category_id')->constrained('device_categories')->cascadeOnDelete();
            $table->foreignId('problem_category_id')->constrained('problem_categories')->cascadeOnDelete();

            $table->unique(['device_category_id', 'problem_category_id'], 'uq_device_problem_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_category_problem_category');
    }
};
