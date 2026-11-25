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
            $table->timestamp('contacted_at')->nullable()->after('status');
            $table->timestamp('closed_at')->nullable()->after('contacted_at');
            $table->text('closed_reason')->nullable()->after('closed_at');
            $table->foreignId('status_updated_by')
                ->nullable()
                ->after('closed_reason')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->index(['status', 'contacted_at']);
            $table->index(['status', 'closed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropIndex(['status', 'contacted_at']);
            $table->dropIndex(['status', 'closed_at']);
            $table->dropConstrainedForeignId('status_updated_by');
            $table->dropColumn(['contacted_at', 'closed_at', 'closed_reason']);
        });
    }
};
