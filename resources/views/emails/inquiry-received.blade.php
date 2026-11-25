<h2>Nuevo contacto</h2>
<p><strong>Nombre:</strong> {{ $inquiry->name }}</p>
<p><strong>Email:</strong> {{ $inquiry->email }}</p>
<p><strong>Teléfono:</strong> {{ $inquiry->phone }}</p>
@if($inquiry->travel_start_date || $inquiry->travel_end_date)
<p>
	<strong>Fechas de viaje:</strong>
	{{ $inquiry->travel_start_date?->format('d/m/Y') ?: '—' }} - {{ $inquiry->travel_end_date?->format('d/m/Y') ?: '—' }}
</p>
@endif
@if($inquiry->travel_guests)
<p><strong>Huéspedes:</strong> {{ $inquiry->travel_guests }}</p>
@endif
@if($inquiry->property)
<p><strong>Propiedad:</strong> {{ $inquiry->property->name }}</p>
@endif
<p><strong>Mensaje:</strong><br>{{ $inquiry->message }}</p>
<p><small>IP: {{ $inquiry->ip_address }}</small></p>
