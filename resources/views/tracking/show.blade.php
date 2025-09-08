<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking — Mednify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Tracking Order #{{ $order->id }}</h1>
        <div id="map" class="h-96 rounded bg-white"></div>
    </div>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        const map = L.map('map').setView([{{ $order->pharmacy?->latitude ?? 0 }}, {{ $order->pharmacy?->longitude ?? 0 }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
        
        let pharmacyMarker = null;
        let riderMarker = null;
        
        @if($order->pharmacy)
            pharmacyMarker = L.marker([{{ $order->pharmacy->latitude }}, {{ $order->pharmacy->longitude }}]).addTo(map).bindPopup('Pharmacy');
        @endif
        
        @if($order->rider)
            riderMarker = L.marker([{{ $order->rider->latitude ?? 0 }}, {{ $order->rider->longitude ?? 0 }}]).addTo(map).bindPopup('Rider');
        @endif

        // Initialize Pusher for real-time updates
        const pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', {
            cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
            encrypted: true
        });

        const channel = pusher.subscribe('rider-location');
        channel.bind('App\\Events\\RiderLocationUpdated', function(data) {
            @if($order->rider)
                if (data.rider_id === {{ $order->rider->id }}) {
                    if (riderMarker) {
                        map.removeLayer(riderMarker);
                    }
                    riderMarker = L.marker([data.latitude, data.longitude]).addTo(map).bindPopup('Rider: ' + data.name);
                }
            @endif
        });
    </script>
</body>
</html>

