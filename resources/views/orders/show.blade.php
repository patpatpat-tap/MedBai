<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #{{ $order->id }} — Mednify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Order #{{ $order->id }}</h1>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg p-4">
                <div class="font-semibold">Status: <span class="text-indigo-700">{{ ucfirst($order->status) }}</span></div>
                <div class="mt-2">Total: $ {{ number_format($order->total,2) }}</div>
                <div class="mt-4">
                    <div class="text-sm text-gray-500 mb-3 font-medium">Order Items</div>
                    <div class="space-y-2">
                        @foreach($order->items as $it)
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-gradient-to-br from-indigo-50 to-blue-50 rounded flex items-center justify-center">
                                        @if($it->medicine?->image_path)
                                            <img src="{{ asset(str_replace('storage/app/public/', 'storage/', $it->medicine->image_path)) }}" class="w-full h-full object-cover rounded">
                                        @else
                                            <div class="text-indigo-400 text-xs font-bold">{{ substr($it->medicine?->name ?? 'M', 0, 2) }}</div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $it->medicine?->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $it->medicine?->brand }} × {{ $it->quantity }}</div>
                                    </div>
                                </div>
                                <span class="text-sm font-semibold text-indigo-700">$ {{ number_format($it->line_total,2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg p-4">
                <div class="font-semibold mb-2">Live Rider Tracking</div>
                <div id="map" class="h-72 rounded"></div>
                <div class="text-xs text-gray-500 mt-2">Rider: {{ $order->rider?->name ?? 'Assigning...' }}</div>
            </div>
        </div>
    </div>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        const map = L.map('map').setView([{{ $order->delivery_latitude ?? $order->pharmacy?->latitude ?? 0 }}, {{ $order->delivery_longitude ?? $order->pharmacy?->longitude ?? 0 }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);
        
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
                    
                    // Update rider info
                    document.querySelector('.text-xs.text-gray-500.mt-2').textContent = 'Rider: ' + data.name + ' (Updated: ' + new Date(data.updated_at).toLocaleTimeString() + ')';
                }
            @endif
        });
    </script>
</body>
</html>

