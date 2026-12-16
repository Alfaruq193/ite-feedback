<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('it_feedbacks', function (Blueprint $table): void {
            $table->id();
            $table->string('employee_name', 100);
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->string('device_type', 50);
            $table->foreignId('problem_category_id')->constrained('problem_categories')->restrictOnDelete();
            $table->text('other_problem_desc')->nullable();
            $table->foreignId('verified_category_id')->nullable()->constrained('problem_categories')->restrictOnDelete();
            $table->smallInteger('satisfaction_score');
            $table->text('additional_notes')->nullable();
            $table->foreignId('qr_token_id')->constrained('qr_tokens')->restrictOnDelete();
            $table->timestampTz('created_at')->useCurrent();

            $table->index('created_at');
            $table->index('department_id');
            $table->index('problem_category_id');
            $table->index('verified_category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('it_feedbacks');
    }
};
