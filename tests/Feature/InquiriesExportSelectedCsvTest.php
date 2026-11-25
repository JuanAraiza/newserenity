<?php

namespace Tests\Feature;

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InquiriesExportSelectedCsvTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_downloads_csv_for_selected_records_only(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa export selected',
            'slug' => 'villa-export-selected',
            'is_published' => true,
        ]);

        $firstInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead selected 1',
            'email' => 'selected1@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $secondInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead selected 2',
            'email' => 'selected2@example.com',
            'status' => Inquiry::STATUS_CONTACTED,
            'source' => 'public-web',
        ]);

        Livewire::test(ListInquiries::class)
            ->assertTableBulkActionExists('export_selected_csv')
            ->callTableBulkAction('export_selected_csv', [$firstInquiry, $secondInquiry])
            ->assertFileDownloaded();
    }
}
