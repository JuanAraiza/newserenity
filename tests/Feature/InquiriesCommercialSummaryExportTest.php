<?php

namespace Tests\Feature;

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class InquiriesCommercialSummaryExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_downloads_commercial_summary_csv_for_date_range(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa resumen comercial',
            'slug' => 'villa-resumen-comercial',
            'is_published' => true,
        ]);

        Carbon::setTestNow('2026-02-10 10:00:00');
        Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead dentro rango',
            'email' => 'within@example.com',
            'status' => Inquiry::STATUS_CLOSED,
            'source' => 'public-web',
        ]);

        Carbon::setTestNow('2026-01-10 10:00:00');
        Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead fuera rango',
            'email' => 'outside@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Carbon::setTestNow();

        Livewire::test(ListInquiries::class)
            ->call('exportCommercialSummaryCsv', [
                'from' => '2026-02-01',
                'until' => '2026-02-28',
            ])
            ->assertFileDownloaded();
    }
}
