<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->date('travel_start_date')->nullable()->after('phone');
            $table->date('travel_end_date')->nullable()->after('travel_start_date');
            $table->unsignedSmallInteger('travel_guests')->nullable()->after('travel_end_date');

            $table->index(['travel_start_date', 'travel_end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropIndex(['travel_start_date', 'travel_end_date']);
            $table->dropColumn(['travel_start_date', 'travel_end_date', 'travel_guests']);
        });
    }
};
