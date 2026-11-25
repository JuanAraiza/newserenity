<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('property_images')) {
            return;
        }

        $propertyIds = DB::table('property_images')
            ->select('property_id')
            ->where('is_cover', true)
            ->groupBy('property_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('property_id');

        foreach ($propertyIds as $propertyId) {
            $keepId = DB::table('property_images')
                ->where('property_id', $propertyId)
                ->where('is_cover', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->value('id');

            DB::table('property_images')
                ->where('property_id', $propertyId)
                ->where('is_cover', true)
                ->where('id', '!=', $keepId)
                ->update(['is_cover' => false]);
        }

        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::statement('CREATE UNIQUE INDEX property_images_unique_cover_per_property ON property_images (CASE WHEN is_cover = 1 THEN property_id END)');
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX property_images_unique_cover_per_property ON property_images (property_id) WHERE is_cover = true');
            return;
        }

        DB::statement('CREATE UNIQUE INDEX property_images_unique_cover_per_property ON property_images ((CASE WHEN is_cover = 1 THEN property_id ELSE NULL END))');
    }

    public function down(): void
    {
        if (!Schema::hasTable('property_images')) {
            return;
        }

        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS property_images_unique_cover_per_property');
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS property_images_unique_cover_per_property');
            return;
        }

        DB::statement('DROP INDEX property_images_unique_cover_per_property ON property_images');
    }
};
