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

class InquiriesCommercialFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_by_status_updated_by_limits_records(): void
    {
        $manager = User::factory()->create();
        $updaterOne = User::factory()->create();
        $updaterTwo = User::factory()->create();

        $property = Property::query()->create([
            'name' => 'Villa filtros comerciales',
            'slug' => 'villa-filtros-comerciales',
            'is_published' => true,
        ]);

        $firstInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead updater 1',
            'email' => 'updater1@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $secondInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead updater 2',
            'email' => 'updater2@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $this->actingAs($updaterOne);
        $firstInquiry->update(['status' => Inquiry::STATUS_CONTACTED]);

        $this->actingAs($updaterTwo);
        $secondInquiry->update(['status' => Inquiry::STATUS_CONTACTED]);

        $this->actingAs($manager);

        Livewire::test(ListInquiries::class)
            ->filterTable('status_updated_by', (string) $updaterOne->id)
            ->assertCanSeeTableRecords([$firstInquiry])
            ->assertCanNotSeeTableRecords([$secondInquiry]);
    }

    public function test_filter_by_status_change_date_range_limits_records(): void
    {
        $manager = User::factory()->create();

        $property = Property::query()->create([
            'name' => 'Villa rango comercial',
            'slug' => 'villa-rango-comercial',
            'is_published' => true,
        ]);

        Carbon::setTestNow('2026-02-05 10:00:00');

        $oldInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead antiguo',
            'email' => 'old-change@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $this->actingAs($manager);
        $oldInquiry->update(['status' => Inquiry::STATUS_CONTACTED]);

        Carbon::setTestNow('2026-02-24 10:00:00');

        $recentInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Lead reciente',
            'email' => 'recent-change@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $recentInquiry->update(['status' => Inquiry::STATUS_CONTACTED]);

        Carbon::setTestNow();

        Livewire::test(ListInquiries::class)
            ->filterTable('status_change_range', [
                'from' => '2026-02-15',
                'until' => '2026-02-28',
            ])
            ->assertCanSeeTableRecords([$recentInquiry])
            ->assertCanNotSeeTableRecords([$oldInquiry]);
    }
}
