<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacist Dashboard — Mednify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Pharmacist Dashboard</h1>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h2 class="font-semibold mb-2">Pending Prescriptions</h2>
                <div class="bg-white rounded-lg divide-y">
                    @foreach($pendingPrescriptions as $p)
                        <a href="{{ route('pharmacist.review', $p) }}" class="block p-3 hover:bg-gray-50">
                            <div class="font-medium">Prescription #{{ $p->id }}</div>
                            <div class="text-xs text-gray-500">Status: {{ $p->status }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
            <div>
                <h2 class="font-semibold mb-2">Recent Orders</h2>
                <div class="bg-white rounded-lg divide-y">
                    @foreach($orders as $o)
                        <a href="{{ route('orders.show', $o) }}" class="block p-3 hover:bg-gray-50">
                            <div class="font-medium">Order #{{ $o->id }}</div>
                            <div class="text-xs text-gray-500">Status: {{ $o->status }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</body>
</html>

