<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_maintenance_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_staff_id')->nullable()->constrained('maintenance_staff')->nullOnDelete();
            $table->string('title');
            $table->string('maintenance_type')->default('preventive');
            $table->unsignedInteger('frequency_days')->nullable();
            $table->date('next_due_date')->nullable();
            $table->date('last_completed_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['property_id', 'is_active']);
            $table->index(['next_due_date', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_maintenance_plans');
    }
};
