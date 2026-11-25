<?php

namespace Tests\Feature;

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InquiriesExportCsvTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_downloads_csv_from_inquiries_list_with_active_filters(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa export csv',
            'slug' => 'villa-export-csv',
            'is_published' => true,
        ]);

        Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead export 1',
            'email' => 'export1@example.com',
            'status' => Inquiry::STATUS_CONTACTED,
            'source' => 'public-web',
        ]);

        Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead export 2',
            'email' => 'export2@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Livewire::test(ListInquiries::class)
            ->filterTable('status', Inquiry::STATUS_CONTACTED)
            ->call('exportFilteredCsv')
            ->assertFileDownloaded();
    }
}
