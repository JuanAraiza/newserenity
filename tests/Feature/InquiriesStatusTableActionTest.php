<?php

namespace Tests\Feature;

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InquiriesStatusTableActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_mark_contacted_table_action_updates_inquiry_status(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa status table',
            'slug' => 'villa-status-table',
            'is_published' => true,
        ]);

        $inquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente status',
            'email' => 'status@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Livewire::test(ListInquiries::class)
            ->assertTableActionVisible('mark_contacted', $inquiry)
            ->callTableAction('mark_contacted', $inquiry);

        $this->assertSame(Inquiry::STATUS_CONTACTED, $inquiry->fresh()->status);
        $this->assertNotNull($inquiry->fresh()->contacted_at);
        $this->assertSame($user->id, $inquiry->fresh()->status_updated_by);
        $this->assertDatabaseHas('inquiry_status_changes', [
            'inquiry_id' => $inquiry->id,
            'to_status' => Inquiry::STATUS_CONTACTED,
            'changed_by' => $user->id,
        ]);
    }

    public function test_mark_closed_table_action_updates_tracking_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa status close table',
            'slug' => 'villa-status-close-table',
            'is_published' => true,
        ]);

        $inquiry = Inquiry::query()->create([
            'property_id' => $property->id,
            'name' => 'Cliente cierre status',
            'email' => 'status-close@example.com',
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
        ]);

        Livewire::test(ListInquiries::class)
            ->assertTableActionVisible('mark_closed', $inquiry)
            ->callTableAction('mark_closed', $inquiry, [
                'closed_reason' => 'Reservó por otro canal',
            ]);

        $inquiry->refresh();

        $this->assertSame(Inquiry::STATUS_CLOSED, $inquiry->status);
        $this->assertNotNull($inquiry->contacted_at);
        $this->assertNotNull($inquiry->closed_at);
        $this->assertSame('Reservó por otro canal', $inquiry->closed_reason);
        $this->assertSame($user->id, $inquiry->status_updated_by);
        $this->assertDatabaseHas('inquiry_status_changes', [
            'inquiry_id' => $inquiry->id,
            'from_status' => Inquiry::STATUS_NEW,
            'to_status' => Inquiry::STATUS_CLOSED,
            'changed_by' => $user->id,
            'closed_reason' => 'Reservó por otro canal',
        ]);
    }
}
