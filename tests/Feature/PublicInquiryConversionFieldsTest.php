<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicInquiryConversionFieldsTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_inquiry_persists_travel_dates_and_guests(): void
    {
        Mail::fake();

        $property = Property::query()->create([
            'name' => 'Villa Inquiry',
            'slug' => 'villa-inquiry',
            'is_published' => true,
        ]);

        $response = $this->post(route('inquiries.store'), [
            'property_id' => $property->id,
            'name' => 'Cliente Demo',
            'email' => 'cliente@example.com',
            'phone' => '555-1234',
            'travel_start_date' => '2026-09-10',
            'travel_end_date' => '2026-09-15',
            'travel_guests' => 4,
            'message' => 'Quiero confirmar disponibilidad para esas fechas.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'property_id' => $property->id,
            'name' => 'Cliente Demo',
            'email' => 'cliente@example.com',
            'travel_guests' => 4,
            'status' => Inquiry::STATUS_NEW,
        ]);

        $inquiry = Inquiry::query()->first();
        $this->assertNotNull($inquiry);
        $this->assertSame('2026-09-10', $inquiry->travel_start_date?->format('Y-m-d'));
        $this->assertSame('2026-09-15', $inquiry->travel_end_date?->format('Y-m-d'));
        $this->assertSame(4, $inquiry->travel_guests);
        $this->assertSame(Inquiry::STATUS_NEW, $inquiry->status);
    }

    public function test_store_inquiry_rejects_invalid_travel_date_range(): void
    {
        $property = Property::query()->create([
            'name' => 'Villa Fechas',
            'slug' => 'villa-fechas',
            'is_published' => true,
        ]);

        $response = $this->from(route('properties.show', $property->slug))
            ->post(route('inquiries.store'), [
                'property_id' => $property->id,
                'name' => 'Cliente Demo',
                'email' => 'cliente@example.com',
                'travel_start_date' => '2026-10-20',
                'travel_end_date' => '2026-10-15',
                'travel_guests' => 2,
            ]);

        $response->assertRedirect(route('properties.show', $property->slug));
        $response->assertSessionHasErrors('travel_end_date');

        $this->assertDatabaseCount('inquiries', 0);
    }
}
