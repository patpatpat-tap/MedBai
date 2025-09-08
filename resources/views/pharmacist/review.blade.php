<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Prescription — Mednify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Review Prescription #{{ $prescription->id }}</h1>
        <div class="bg-white rounded-lg p-4">
            <img src="{{ asset('storage/'.$prescription->image_path) }}" class="w-full rounded">
            <form action="{{ route('pharmacist.update', $prescription) }}" method="post" class="mt-4 space-y-3">
                @csrf
                <select name="status" class="rounded border-gray-300">
                    <option value="approved">Approve</option>
                    <option value="rejected">Disapprove</option>
                </select>
                <textarea name="remarks" class="w-full rounded border-gray-300" placeholder="Remarks (optional)"></textarea>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Submit</button>
            </form>
        </div>
    </div>
</body>
</html>

