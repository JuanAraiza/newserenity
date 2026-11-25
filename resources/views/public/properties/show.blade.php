@extends('public.layouts.app')

@section('title', $property->meta_title ?: $property->name)
@section('meta_description', $property->meta_description ?: ($property->short_description ?: 'Conoce los detalles de esta propiedad en Serenity Rentals.'))
@section('canonical_url', route('properties.show', $property->slug))
@section('og_type', 'article')
@section('og_title', $property->meta_title ?: $property->name)
@section('og_description', $property->meta_description ?: ($property->short_description ?: 'Conoce los detalles de esta propiedad en Serenity Rentals.'))
@section('og_url', route('properties.show', $property->slug))
@php
    $ogImage = optional($property->images->firstWhere('is_cover', true) ?? $property->images->first())->path;
@endphp
@if($ogImage)
    @section('og_image', asset('storage/' . $ogImage))
@endif
@section('header_actions')
    <a href="{{ route('properties.index') }}" class="sr-header-pill">Back to rentals</a>
    <a href="#inquiry-form" class="sr-header-pill">Check availability</a>
    <a href="{{ route('properties.index') }}" class="sr-header-pill">Favorites</a>
@endsection
@section('structured_data')
    @php
        $propertyUrl = route('properties.show', $property->slug);
        $breadcrumbsSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Inicio',
                    'item' => route('home'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Propiedades en renta',
                    'item' => route('properties.index'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $property->name,
                    'item' => $propertyUrl,
                ],
            ],
        ];

        $lodgingSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'LodgingBusiness',
            'name' => $property->name,
            'description' => $property->meta_description ?: ($property->short_description ?: strip_tags((string) $property->description)),
            'url' => $propertyUrl,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $property->location?->name,
            ],
            'numberOfRooms' => $property->bedrooms,
            'occupancy' => [
                '@type' => 'QuantitativeValue',
                'maxValue' => $property->guests,
            ],
            'petsAllowed' => false,
            'image' => $ogImage ? asset('storage/' . $ogImage) : asset('favicon.ico'),
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'USD',
                'price' => $property->price_weekly,
                'url' => $propertyUrl,
                'availability' => 'https://schema.org/InStock',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbsSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($lodgingSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('content')
<div class="space-y-5 sm:space-y-8">
    <div class="sr-text-muted text-[10px] sm:text-[11px] uppercase tracking-[0.14em]">
        <a href="{{ route('home') }}" class="hover:text-stone-900">Inicio</a>
        <span class="mx-2">›</span>
        <a href="{{ route('properties.index') }}" class="hover:text-stone-900">Rentals</a>
        <span class="mx-2">›</span>
        <span class="text-stone-700">{{ $property->name }}</span>
    </div>

    <section class="rounded-3xl overflow-hidden border border-stone-200 bg-white shadow-sm">
        <div class="grid lg:grid-cols-3 gap-0">
            <div class="lg:col-span-2">
                @php
                    $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                @endphp
                @if($coverImage)
                    <img src="{{ asset('storage/' . $coverImage->path) }}" alt="{{ $property->name }}" class="w-full h-56 sm:h-[27rem] object-cover">
                @else
                    <div class="w-full h-56 sm:h-[27rem] bg-stone-200"></div>
                @endif
            </div>
            <div class="p-5 sm:p-6 lg:p-8 bg-slate-900 text-white flex flex-col justify-between gap-5">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-amber-300">{{ $property->location?->name }}</p>
                    <h1 class="mt-2 sm:mt-3 text-[24px] sm:text-[32px] font-semibold leading-tight">{{ $property->name }}</h1>
                    <p class="mt-4 text-slate-300">{{ $property->bedrooms }} hab · {{ $property->bathrooms }} baños · {{ $property->guests }} huéspedes</p>
                </div>
                <div class="mt-2 sm:mt-8">
                    <p class="text-sm text-slate-300 uppercase tracking-[0.16em]">FROM</p>
                    <p class="text-[34px] sm:text-5xl font-semibold leading-none">US$ {{ number_format((float) ($property->price_weekly / 7), 0) }}</p>
                    <p class="text-sm text-slate-300">/ night</p>
                </div>
            </div>
        </div>
    </section>

    <div class="grid lg:grid-cols-3 gap-8">
        <section class="lg:col-span-2 space-y-6">
            @if($property->images->count() > 1)
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach($property->images->skip(1) as $img)
                        <img src="{{ asset('storage/' . $img->path) }}" alt="{{ $property->name }}" class="w-full h-52 object-cover rounded-xl border border-stone-200">
                    @endforeach
                </div>
            @endif

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <h2 class="font-semibold text-xl mb-2">Descripción</h2>
                <div class="prose max-w-none prose-stone">{!! $property->description !!}</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <h2 class="font-semibold text-xl mb-3">Amenidades</h2>
                @php
                    $amenitiesByType = $property->amenities
                        ->sortBy('sort_order')
                        ->groupBy(fn ($amenity) => $amenity->type?->name ?: 'Otras amenidades');
                @endphp
                <div class="space-y-4">
                    @foreach($amenitiesByType as $typeName => $items)
                        <div>
                            <h3 class="sr-text-muted text-xs font-semibold uppercase tracking-[0.14em] mb-2">{{ $typeName }}</h3>
                            <ul class="flex flex-wrap gap-2 text-sm text-slate-700">
                                @foreach($items as $amenity)
                                    @php
                                        $iconLabel = trim(($amenity->type?->name ?? '').' '.$amenity->name);
                                    @endphp
                                    <li class="sr-chip-amenity px-3 py-1"><span class="sr-chip-amenity-icon" aria-hidden="true">{!! \App\Support\AmenityIcon::svgForLabel($iconLabel, 'h-4 w-4') !!}</span><span>{{ $amenity->name }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($property->rates->isNotEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <h2 class="font-semibold text-xl mb-3">Tarifas</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                            <tr class="text-left border-b border-stone-200 text-stone-600">
                                <th class="py-2 pr-4">Temporada</th>
                                <th class="py-2 pr-4">Diaria</th>
                                <th class="py-2 pr-4">Semanal</th>
                                <th class="py-2 pr-4">Mensual</th>
                                <th class="py-2">Noches mín.</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($property->rates as $rate)
                                <tr class="border-b border-stone-100 last:border-0">
                                    <td class="py-2 pr-4">{{ $rate->season?->name ?? $rate->season_name ?? 'General' }}</td>
                                    <td class="py-2 pr-4">{{ $rate->daily_rate ? '$'.number_format((float) $rate->daily_rate, 2) : '—' }}</td>
                                    <td class="py-2 pr-4">{{ $rate->weekly_rate ? '$'.number_format((float) $rate->weekly_rate, 2) : '—' }}</td>
                                    <td class="py-2 pr-4">{{ $rate->monthly_rate ? '$'.number_format((float) $rate->monthly_rate, 2) : '—' }}</td>
                                    <td class="py-2">{{ $rate->minimum_nights ?: '—' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if($property->rateRestrictions->isNotEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <h2 class="font-semibold text-xl mb-3">Restricciones</h2>
                    <ul class="grid sm:grid-cols-2 gap-2 text-sm text-slate-700">
                        @foreach($property->rateRestrictions as $restriction)
                            <li>• {{ $restriction->name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($property->show_availability && $property->availabilities->isNotEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <h2 class="font-semibold text-xl mb-3">Disponibilidad</h2>
                    <div class="space-y-2 text-sm">
                        @foreach($property->availabilities as $availability)
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border border-stone-200 rounded-xl px-3 py-2">
                                <div class="font-medium">{{ $availability->title ?: 'Bloque de calendario' }}</div>
                                <div class="text-stone-600">
                                    {{ $availability->start_date->format('d/m/Y') }} - {{ $availability->end_date->format('d/m/Y') }}
                                    @if($availability->type)
                                        · {{ $availability->type }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <aside class="space-y-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 lg:sticky lg:top-24 shadow-sm" id="inquiry-form">
                <h3 class="font-semibold mb-3 text-lg">Solicitar información</h3>
                <p class="text-sm text-slate-600 mb-4">Te respondemos con disponibilidad y propuesta según tus fechas.</p>
                <p class="sr-text-muted text-xs mb-4 uppercase tracking-[0.14em]">Response time: 24 hours</p>

                @if ($errors->any())
                    <div class="mb-3 rounded bg-red-100 text-red-700 p-2 text-sm">
                        Revisa los campos del formulario.
                    </div>
                @endif

                <form method="POST" action="{{ route('inquiries.store') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id }}">

                    <div>
                        <label for="name" class="block text-xs font-medium text-slate-600 mb-1">Nombre</label>
                        <input id="name" name="name" value="{{ old('name') }}" placeholder="Nombre" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200" required>
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                        <input id="email" name="email" value="{{ old('email') }}" type="email" placeholder="Email" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200" required>
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-medium text-slate-600 mb-1">Teléfono</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="Teléfono" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label for="travel_start_date" class="block text-xs font-medium text-slate-600 mb-1">Check-in</label>
                            <input id="travel_start_date" type="date" name="travel_start_date" value="{{ old('travel_start_date') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        </div>
                        <div>
                            <label for="travel_end_date" class="block text-xs font-medium text-slate-600 mb-1">Check-out</label>
                            <input id="travel_end_date" type="date" name="travel_end_date" value="{{ old('travel_end_date') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        </div>
                    </div>
                    <div>
                        <label for="travel_guests" class="block text-xs font-medium text-slate-600 mb-1">Número de huéspedes</label>
                        <input id="travel_guests" type="number" min="1" max="50" name="travel_guests" value="{{ old('travel_guests') }}" placeholder="Número de huéspedes" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    </div>
                    <div>
                        <label for="message" class="block text-xs font-medium text-slate-600 mb-1">Mensaje</label>
                        <textarea id="message" name="message" placeholder="Mensaje" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200" rows="4">{{ old('message') }}</textarea>
                    </div>

                    <button class="sr-btn-primary w-full rounded-xl py-2.5 font-medium uppercase tracking-[0.14em] text-xs">Check availability</button>
                </form>
            </div>
        </aside>
    </div>
</div>
@endsection
