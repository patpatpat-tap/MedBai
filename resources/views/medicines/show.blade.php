@extends('layouts.app')

@section('title', $medicine->name)

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('medicines.index') }}" class="text-gray-500 hover:text-teal-600 transition-colors duration-200">
                    <i class="fas fa-home mr-1"></i>Medicines
                </a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-900 font-medium">{{ $medicine->name }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Image -->
            <div class="space-y-4">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="aspect-square bg-gradient-to-br from-teal-50 to-teal-100 relative">
                        @if($medicine->image_path)
                            <img src="{{ asset(str_replace('storage/app/public/', 'storage/', $medicine->image_path)) }}" 
                                 alt="{{ $medicine->name }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-teal-400 text-8xl font-bold">{{ substr($medicine->name, 0, 2) }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Product Information -->
            <div class="space-y-6">
                <!-- Badges -->
                <div class="flex items-center gap-3">
                    @if($medicine->category)
                        <span class="px-3 py-1 bg-teal-100 text-teal-700 text-sm font-medium rounded-full">
                            {{ $medicine->category->name }}
                        </span>
                    @endif
                    @if($medicine->is_prescription_only)
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-sm font-medium rounded-full">
                            <i class="fas fa-prescription-bottle-alt mr-1"></i>Prescription Required
                        </span>
                    @endif
                </div>

                <!-- Product Title -->
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $medicine->name }}</h1>
                    <p class="text-xl text-gray-600">{{ $medicine->brand }} {{ $medicine->type ? '· '.$medicine->type : '' }}</p>
                </div>

                <!-- Price -->
                <div class="text-4xl font-bold text-teal-600">${{ number_format($medicine->price, 2) }}</div>

                <!-- Description -->
                @if($medicine->description)
                    <div class="prose prose-gray max-w-none">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $medicine->description }}</p>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="space-y-4">
                    @if($medicine->is_prescription_only)
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 mr-3"></i>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-yellow-900 mb-2">Prescription Required</h4>
                                    <p class="text-yellow-800 text-sm mb-3">This medicine requires a valid prescription from a licensed healthcare provider.</p>
                                    <a href="{{ route('prescriptions.upload') }}" 
                                       class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                        <i class="fas fa-upload mr-2"></i>Upload Prescription
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Quantity and Add to Cart -->
                        <div class="bg-white rounded-xl border border-gray-200 p-6">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-3">
                                    <label class="text-sm font-medium text-gray-700">Quantity:</label>
                                    <div class="flex items-center border border-gray-300 rounded-lg">
                                        <button type="button" onclick="decreaseQuantity()" class="px-3 py-2 text-gray-600 hover:text-gray-800">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" id="quantity" value="1" min="1" class="w-16 text-center border-0 focus:ring-0">
                                        <button type="button" onclick="increaseQuantity()" class="px-3 py-2 text-gray-600 hover:text-gray-800">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <form action="{{ route('cart.add', $medicine) }}" method="post" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="quantity" id="hidden-quantity" value="1">
                                    <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 hover:scale-105">
                                        <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Buy Now Button -->
                        <a href="{{ route('checkout') }}" 
                           class="block w-full bg-white border-2 border-teal-600 text-teal-600 hover:bg-teal-50 font-semibold py-3 px-6 rounded-lg transition-all duration-200 text-center">
                            <i class="fas fa-bolt mr-2"></i>Buy Now (Nearest Pharmacy)
                        </a>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Details</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Brand:</span>
                            <span class="font-medium text-gray-900 ml-2">{{ $medicine->brand }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Type:</span>
                            <span class="font-medium text-gray-900 ml-2">{{ $medicine->type ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Category:</span>
                            <span class="font-medium text-gray-900 ml-2">{{ $medicine->category->name ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Stock:</span>
                            <span class="font-medium text-gray-900 ml-2">{{ $medicine->stock > 0 ? 'In Stock' : 'Out of Stock' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suggested Products -->
        @if($suggested->count() > 0)
            <div class="mt-16">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">You may also like</h2>
                    <p class="text-gray-600">Discover similar medicines that might interest you</p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($suggested as $suggestedMedicine)
                        <a href="{{ route('medicines.show', $suggestedMedicine) }}" 
                           class="medicine-card bg-white rounded-xl shadow-md overflow-hidden group">
                            <div class="aspect-square bg-gradient-to-br from-teal-50 to-teal-100 relative overflow-hidden">
                                @if($suggestedMedicine->image_path)
                                    <img src="{{ asset(str_replace('storage/app/public/', 'storage/', $suggestedMedicine->image_path)) }}" 
                                         alt="{{ $suggestedMedicine->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-teal-400 text-3xl font-bold">{{ substr($suggestedMedicine->name, 0, 2) }}</div>
                                    </div>
                                @endif
                                
                                @if($suggestedMedicine->category)
                                    <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-teal-600 text-xs font-medium px-2 py-1 rounded-full">
                                        {{ $suggestedMedicine->category->name }}
                                    </div>
                                @endif
                            </div>
                            
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 text-lg mb-1 group-hover:text-teal-600 transition-colors duration-200 line-clamp-2">
                                    {{ $suggestedMedicine->name }}
                                </h3>
                                <p class="text-sm text-gray-500 mb-2">{{ $suggestedMedicine->brand }}</p>
                                <div class="text-teal-600 font-bold text-lg">${{ number_format($suggestedMedicine->price, 2) }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const hiddenInput = document.getElementById('hidden-quantity');
    const currentValue = parseInt(quantityInput.value);
    quantityInput.value = currentValue + 1;
    hiddenInput.value = currentValue + 1;
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const hiddenInput = document.getElementById('hidden-quantity');
    const currentValue = parseInt(quantityInput.value);
    if (currentValue > 1) {
        quantityInput.value = currentValue - 1;
        hiddenInput.value = currentValue - 1;
    }
}

// Update hidden input when quantity changes
document.getElementById('quantity').addEventListener('input', function() {
    document.getElementById('hidden-quantity').value = this.value;
});
</script>
@endsection