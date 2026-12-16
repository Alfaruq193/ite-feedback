<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('problem_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('group_name', 50);
            $table->string('symptom_label', 150);
            $table->boolean('is_self_solvable')->default(false);
            $table->boolean('is_other')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('problem_categories');
    }
};
