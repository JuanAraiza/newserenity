@extends('public.layouts.app')

@section('title', 'Propiedades en renta')
@section('meta_description', 'Explora propiedades en renta y long term stays en Serenity Rentals.')
@section('canonical_url', route('properties.index'))
@section('og_title', 'Propiedades en renta | Serenity Rentals')
@section('og_description', 'Explora propiedades en renta y long term stays en Serenity Rentals.')
@section('og_url', route('properties.index'))
@section('header_actions')
    <a href="#filters" class="sr-header-pill">Search</a>
    <a href="#filters" class="sr-header-pill">Filters</a>
    <a href="{{ route('properties.index') }}" class="sr-header-pill">Favorites</a>
@endsection
@section('structured_data')
    @php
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
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbsSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('content')
<section class="hidden sm:block mb-5 sm:mb-7 overflow-hidden rounded-3xl border border-slate-300 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 text-white">
    <div class="px-4 sm:px-10 lg:px-14 py-7 sm:py-9">
        <p class="text-xs uppercase tracking-[0.2em] text-amber-300 mb-3">Serenity Vacation Rentals</p>
        <h1 class="text-[22px] sm:text-[38px] leading-tight font-semibold tracking-tight max-w-3xl">Encuentra tu estancia ideal en San Miguel de Allende</h1>
        <p class="mt-2.5 max-w-2xl text-slate-200 text-sm">Propiedades seleccionadas para escapadas, temporadas largas y viajes en grupo.</p>
        <div class="mt-4 sm:mt-6 flex flex-wrap gap-2 text-[10px] sm:text-xs uppercase tracking-wide">
            <span class="sr-chip-accent px-3 py-1">Vacation Rentals</span>
            <span class="sr-chip-accent px-3 py-1">Long stays</span>
            <span class="sr-chip-accent px-3 py-1">Concierge service</span>
        </div>
    </div>
</section>

<section class="sm:hidden mb-4 rounded-2xl border border-slate-200 bg-white p-4">
    <p class="sr-text-muted text-[11px] uppercase tracking-[0.16em]">Serenity Vacation Rentals</p>
    <h1 class="mt-1 text-xl font-semibold tracking-tight">Rentals en San Miguel</h1>
    <p class="mt-1 text-sm text-stone-600">Busca por fechas, ubicación y huéspedes.</p>
</section>

<div class="mb-4 sm:mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h2 class="text-xl sm:text-2xl font-semibold tracking-tight">Propiedades en renta</h2>
        <p class="text-sm text-stone-600">Explora disponibilidad, amenidades y precios por semana.</p>
    </div>
    <p class="sr-text-muted text-xs uppercase tracking-[0.16em]">{{ $properties->total() }} accommodations</p>
</div>

<div class="mb-4 flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3" id="filters">
    <div class="flex items-center gap-2 text-xs font-semibold tracking-wide uppercase">
        <button type="button" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-3 sm:px-4 py-2 text-slate-800">Search</button>
        <button type="button" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-3 sm:px-4 py-2 text-slate-800">Filters</button>
    </div>
    <p class="sr-text-muted text-xs uppercase tracking-[0.14em]">Showing {{ $properties->firstItem() ?? 0 }} - {{ $properties->lastItem() ?? 0 }} of {{ $properties->total() }} accommodations</p>
</div>

<div class="space-y-6">
    <aside class="bg-white rounded-2xl border border-slate-200 p-4 lg:p-5 shadow-sm">
        <form method="GET" action="{{ route('properties.index') }}" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-stone-600 mb-1">Buscar</label>
                <input name="q" value="{{ request('q') }}" placeholder="Nombre de propiedad" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 mb-1">Ubicación</label>
                <select name="location" class="w-full border border-slate-300 rounded-xl px-3 py-2.5">
                    <option value="">Todas</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" @selected(request('location') == $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 mb-1">Check-in</label>
                <input type="date" name="check_in" value="{{ request('check_in') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 mb-1">Check-out</label>
                <input type="date" name="check_out" value="{{ request('check_out') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-600 mb-1">Amenidad</label>
                <select name="amenity" class="w-full border border-slate-300 rounded-xl px-3 py-2.5">
                    <option value="">Todas</option>
                    @foreach($amenities as $amenity)
                        <option value="{{ $amenity->id }}" @selected(request('amenity') == $amenity->id)>{{ $amenity->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 mb-1">Habitaciones mín.</label>
                <input type="number" min="0" name="bedrooms" value="{{ request('bedrooms') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 mb-1">Huéspedes mín.</label>
                <input type="number" min="0" name="guests" value="{{ request('guests') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 mb-1">Precio semanal máx.</label>
                <input type="number" min="0" name="price_max" value="{{ request('price_max') }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            <div class="lg:col-span-2 flex flex-wrap items-center gap-2.5">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="long_term" value="1" @checked(request('long_term'))>
                    <span>Solo long term</span>
                </label>
                <button class="sr-btn-primary rounded-xl px-4 py-2.5 font-medium uppercase text-xs tracking-wide">Aplicar filtros</button>
                <a href="{{ route('properties.index') }}" class="border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-100">Limpiar</a>
            </div>
        </form>
    </aside>

    <section>
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">
            @forelse($properties as $property)
                @php
                    $cover = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                @endphp
                <article class="group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow">
                    <a href="{{ route('properties.show', $property->slug) }}" class="block relative">
                        @if($cover)
                            <img src="{{ asset('storage/' . $cover->path) }}" class="w-full h-48 sm:h-52 object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $property->name }}">
                        @else
                            <div class="w-full h-48 sm:h-52 bg-stone-200"></div>
                        @endif
                        @if($property->is_long_term)
                            <span class="sr-badge-dark absolute top-3 left-3 text-xs px-3 py-1">Long term</span>
                        @endif
                    </a>

                    <div class="p-3.5 sm:p-4">
                        <p class="text-xs uppercase tracking-[0.16em] text-slate-500">{{ $property->location?->name }}</p>
                        <h3 class="font-semibold text-base sm:text-[18px] mt-1 line-clamp-2 leading-snug">{{ $property->name }}</h3>
                        <p class="mt-2.5 sm:mt-3 text-sm text-slate-600">{{ $property->bedrooms }} hab · {{ $property->bathrooms }} baños · {{ $property->guests }} huéspedes</p>
                        @php
                            $amenitiesPreview = $property->amenities->take(4);
                            $extraAmenities = max($property->amenities->count() - $amenitiesPreview->count(), 0);
                        @endphp
                        @if($amenitiesPreview->isNotEmpty())
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach($amenitiesPreview as $amenity)
                                    @php
                                        $iconLabel = trim(($amenity->type?->name ?? '').' '.$amenity->name);
                                    @endphp
                                    <span class="sr-chip-amenity px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.08em]"><span class="sr-chip-amenity-icon">{!! \App\Support\AmenityIcon::svgForLabel($iconLabel, 'h-3.5 w-3.5') !!}</span>{{ $amenity->name }}</span>
                                @endforeach
                                @if($extraAmenities > 0)
                                    <span class="sr-badge-subtle px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.08em]">+{{ $extraAmenities }} más</span>
                                @endif
                            </div>
                        @endif
                        <div class="mt-3 sm:mt-4 flex items-center justify-between gap-2">
                            <p class="text-sm text-slate-700 uppercase tracking-wide">FROM <span class="text-lg sm:text-xl font-semibold text-slate-900">US$ {{ number_format((float) ($property->price_weekly / 7), 0) }}</span><span class="text-xs text-slate-500 normal-case"> / night</span></p>
                            <a href="{{ route('properties.show', $property->slug) }}" class="sr-btn-primary inline-flex items-center rounded-xl px-3 py-2 text-[11px] font-semibold tracking-[0.14em]">INFO</a>
                        </div>
                        <p class="sr-text-muted mt-1 text-xs">(US$ {{ number_format((float) (($property->price_weekly / max((int) $property->guests, 1)) / 7), 0) }} pers./night)</p>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-stone-200 bg-white p-8 text-center text-stone-600">
                    No se encontraron propiedades con esos filtros.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $properties->links() }}
        </div>

        <p class="sr-text-muted mt-4 text-center text-xs uppercase tracking-[0.14em] sm:hidden">
            Showing {{ $properties->firstItem() ?? 0 }} - {{ $properties->lastItem() ?? 0 }} of {{ $properties->total() }} accommodations
        </p>
    </section>
</div>
@endsection
