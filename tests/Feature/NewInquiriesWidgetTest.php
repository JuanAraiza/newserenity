<?php

namespace Tests\Feature;

use App\Filament\Widgets\NewInquiriesTable;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NewInquiriesWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_quick_window_filter_limits_records_by_travel_start_date(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa filtros rápidos',
            'slug' => 'villa-filtros-rapidos',
            'is_published' => true,
        ]);

        $todayInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente hoy',
            'email' => 'hoy@example.com',
            'travel_start_date' => now()->toDateString(),
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $nextWeekInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente semana',
            'email' => 'semana@example.com',
            'travel_start_date' => now()->copy()->addDays(5)->toDateString(),
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $outOfRangeInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente fuera',
            'email' => 'fuera@example.com',
            'travel_start_date' => now()->copy()->addDays(20)->toDateString(),
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Livewire::test(NewInquiriesTable::class)
            ->filterTable('quick_window', 'next_7_days')
            ->assertCanSeeTableRecords([$todayInquiry, $nextWeekInquiry])
            ->assertCanNotSeeTableRecords([$outOfRangeInquiry]);
    }

    public function test_mark_contacted_removes_record_from_new_inquiries_widget(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa widget nuevos',
            'slug' => 'villa-widget-nuevos',
            'is_published' => true,
        ]);

        $inquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente widget',
            'email' => 'widget@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Livewire::test(NewInquiriesTable::class)
            ->assertCanSeeTableRecords([$inquiry])
            ->callTableAction('mark_contacted', $inquiry)
            ->assertCanNotSeeTableRecords([$inquiry]);

        $this->assertSame(Inquiry::STATUS_CONTACTED, $inquiry->fresh()->status);
        $this->assertNotNull($inquiry->fresh()->contacted_at);
        $this->assertSame($user->id, $inquiry->fresh()->status_updated_by);
        $this->assertDatabaseHas('inquiry_status_changes', [
            'inquiry_id' => $inquiry->id,
            'to_status' => Inquiry::STATUS_CONTACTED,
            'changed_by' => $user->id,
        ]);
    }

    public function test_bulk_action_marks_visible_new_inquiries_as_contacted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa bulk nuevos',
            'slug' => 'villa-bulk-nuevos',
            'is_published' => true,
        ]);

        $firstInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente bulk 1',
            'email' => 'bulk1@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $secondInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente bulk 2',
            'email' => 'bulk2@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Livewire::test(NewInquiriesTable::class)
            ->assertTableBulkActionExists('mark_visible_contacted')
            ->callTableBulkAction('mark_visible_contacted', [$firstInquiry, $secondInquiry])
            ->assertCanNotSeeTableRecords([$firstInquiry, $secondInquiry]);

        $this->assertSame(Inquiry::STATUS_CONTACTED, $firstInquiry->fresh()->status);
        $this->assertSame(Inquiry::STATUS_CONTACTED, $secondInquiry->fresh()->status);
        $this->assertNotNull($firstInquiry->fresh()->contacted_at);
        $this->assertNotNull($secondInquiry->fresh()->contacted_at);
        $this->assertSame($user->id, $firstInquiry->fresh()->status_updated_by);
        $this->assertSame($user->id, $secondInquiry->fresh()->status_updated_by);
        $this->assertDatabaseHas('inquiry_status_changes', [
            'inquiry_id' => $firstInquiry->id,
            'to_status' => Inquiry::STATUS_CONTACTED,
            'changed_by' => $user->id,
        ]);
        $this->assertDatabaseHas('inquiry_status_changes', [
            'inquiry_id' => $secondInquiry->id,
            'to_status' => Inquiry::STATUS_CONTACTED,
            'changed_by' => $user->id,
        ]);
    }

    public function test_bulk_action_marks_visible_new_inquiries_as_closed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa bulk cerrados',
            'slug' => 'villa-bulk-cerrados',
            'is_published' => true,
        ]);

        $firstInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente cierre 1',
            'email' => 'close1@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        $secondInquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente cierre 2',
            'email' => 'close2@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Livewire::test(NewInquiriesTable::class)
            ->assertTableBulkActionExists('mark_visible_closed')
            ->callTableBulkAction('mark_visible_closed', [$firstInquiry, $secondInquiry])
            ->assertCanNotSeeTableRecords([$firstInquiry, $secondInquiry]);

        $this->assertSame(Inquiry::STATUS_CLOSED, $firstInquiry->fresh()->status);
        $this->assertSame(Inquiry::STATUS_CLOSED, $secondInquiry->fresh()->status);
        $this->assertNotNull($firstInquiry->fresh()->contacted_at);
        $this->assertNotNull($secondInquiry->fresh()->contacted_at);
        $this->assertNotNull($firstInquiry->fresh()->closed_at);
        $this->assertNotNull($secondInquiry->fresh()->closed_at);
        $this->assertSame($user->id, $firstInquiry->fresh()->status_updated_by);
        $this->assertSame($user->id, $secondInquiry->fresh()->status_updated_by);
        $this->assertDatabaseHas('inquiry_status_changes', [
            'inquiry_id' => $firstInquiry->id,
            'to_status' => Inquiry::STATUS_CLOSED,
            'changed_by' => $user->id,
        ]);
        $this->assertDatabaseHas('inquiry_status_changes', [
            'inquiry_id' => $secondInquiry->id,
            'to_status' => Inquiry::STATUS_CLOSED,
            'changed_by' => $user->id,
        ]);
    }
}
