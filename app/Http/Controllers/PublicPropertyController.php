<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Mail\InquiryReceived;
use App\Models\Amenity;
use App\Models\Inquiry;
use App\Models\Location;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicPropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query()
            ->with(['location', 'images', 'amenities'])
            ->published();

        if ($request->filled('location')) {
            $query->where('location_id', $request->integer('location'));
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->integer('bedrooms'));
        }

        if ($request->filled('guests')) {
            $query->where('guests', '>=', $request->integer('guests'));
        }

        if ($request->filled('price_max')) {
            $query->where('price_weekly', '<=', (float) $request->input('price_max'));
        }

        if ($request->filled('amenity')) {
            $amenityId = $request->integer('amenity');
            $query->whereHas('amenities', fn ($q) => $q->where('amenities.id', $amenityId));
        }

        if ($request->boolean('long_term')) {
            $query->where('is_long_term', true);
        }

        if ($request->filled('check_in') && $request->filled('check_out')) {
            try {
                $checkIn = Carbon::parse((string) $request->input('check_in'))->startOfDay();
                $checkOut = Carbon::parse((string) $request->input('check_out'))->startOfDay();

                if ($checkOut->greaterThanOrEqualTo($checkIn)) {
                    $query->whereDoesntHave('availabilities', function ($availabilityQuery) use ($checkIn, $checkOut): void {
                        $availabilityQuery
                            ->where('is_active', true)
                            ->whereDate('start_date', '<=', $checkOut->toDateString())
                            ->whereDate('end_date', '>=', $checkIn->toDateString());
                    });
                }
            } catch (\Throwable) {
                // Si las fechas son inválidas, se ignora el filtro.
            }
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where('name', 'like', "%{$term}%");
        }

        $properties = $query
            ->orderByDesc('is_featured')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $locations = Location::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $amenities = Amenity::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('public.properties.index', compact('properties', 'locations', 'amenities'));
    }

    public function show(string $slug)
    {
        $property = Property::query()
            ->with([
                'location',
                'amenities.type',
                'images',
                'rates' => fn ($query) => $query
                    ->where('is_active', true)
                    ->with('season')
                    ->orderBy('sort_order'),
                'rateRestrictions' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('sort_order'),
                'availabilities' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('start_date'),
            ])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.properties.show', compact('property'));
    }

    public function storeInquiry(StoreInquiryRequest $request)
    {
        $data = $request->validated();

        $inquiry = Inquiry::create([
            ...$data,
            'status' => Inquiry::STATUS_NEW,
            'source' => 'public-web',
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        $inquiry->load('property');

        $to = config('mail.from.address');
        if ($to) {
            Mail::to($to)->send(new InquiryReceived($inquiry));
        }

        return back()->with('success', 'Gracias, recibimos tu mensaje y te contactaremos pronto.');
    }
}
