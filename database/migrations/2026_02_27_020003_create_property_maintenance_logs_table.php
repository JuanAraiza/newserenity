<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_maintenance_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_maintenance_plan_id')->nullable()->constrained('property_maintenance_plans')->nullOnDelete();
            $table->foreignId('maintenance_staff_id')->nullable()->constrained('maintenance_staff')->nullOnDelete();
            $table->date('maintenance_date');
            $table->string('status')->default('completed');
            $table->string('repair_title');
            $table->text('work_description')->nullable();
            $table->text('materials_used')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['property_id', 'maintenance_date']);
            $table->index(['status', 'maintenance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_maintenance_logs');
    }
};
