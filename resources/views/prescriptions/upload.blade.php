<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Prescription — Mednify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-md mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-4">Upload Prescription</h1>
        <form action="{{ route('prescriptions.store') }}" method="post" enctype="multipart/form-data" class="space-y-3 bg-white p-4 rounded-lg">
            @csrf
            <input type="file" name="image" accept="image/*" capture="environment" class="w-full">
            <button class="w-full bg-indigo-600 text-white rounded-lg py-2">Submit</button>
        </form>
    </div>
    
</body>
</html>

