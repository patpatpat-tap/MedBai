@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
                    <p class="text-gray-600 mt-1">Review your selected medicines</p>
                </div>
                <a href="{{ route('medicines.index') }}" class="text-teal-600 hover:text-teal-700 font-medium transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($items->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach($items as $item)
                        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-200">
                            <div class="flex items-center gap-4">
                                <!-- Medicine Image -->
                                <div class="w-20 h-20 bg-gradient-to-br from-teal-50 to-teal-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    @if($item['medicine']?->image_path)
                                        <img src="{{ asset(str_replace('storage/app/public/', 'storage/', $item['medicine']->image_path)) }}" 
                                             alt="{{ $item['medicine']->name }}" 
                                             class="w-full h-full object-cover rounded-xl">
                                    @else
                                        <div class="text-teal-400 text-2xl font-bold">{{ substr($item['medicine']?->name ?? 'M', 0, 2) }}</div>
                                    @endif
                                </div>

                                <!-- Medicine Details -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $item['medicine']?->name }}</h3>
                                    <p class="text-sm text-gray-500 mb-2">{{ $item['medicine']?->brand }} {{ $item['medicine']?->type ? '· '.$item['medicine']->type : '' }}</p>
                                    
                                    @if($item['medicine']?->category)
                                        <span class="inline-block px-2 py-1 bg-teal-100 text-teal-700 text-xs font-medium rounded-full">
                                            {{ $item['medicine']->category->name }}
                                        </span>
                                    @endif
                                    
                                    @if($item['medicine']?->is_prescription_only)
                                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full ml-2">
                                            <i class="fas fa-prescription-bottle-alt mr-1"></i>Rx
                                        </span>
                                    @endif
                                </div>

                                <!-- Quantity and Price -->
                                <div class="text-right">
                                    <div class="text-sm text-gray-500 mb-1">Quantity: {{ $item['quantity'] }}</div>
                                    <div class="text-sm text-gray-500 mb-2">${{ number_format($item['unit_price'], 2) }} each</div>
                                    <div class="text-xl font-bold text-teal-600">${{ number_format($item['line_total'], 2) }}</div>
                                </div>

                                <!-- Remove Button -->
                                <form action="{{ route('cart.remove', $item['medicine']) }}" method="post" class="ml-4">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors duration-200" 
                                            onclick="return confirm('Remove this item from cart?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>
                        
                        <!-- Voucher Section -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Voucher Code</label>
                            <div class="flex gap-2">
                                <input type="text" id="voucher-code" placeholder="Enter code" 
                                       class="flex-1 rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500 text-sm">
                                <button onclick="applyVoucher()" 
                                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                                    Apply
                                </button>
                            </div>
                            <div id="voucher-message" class="text-xs mt-2"></div>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Discount</span>
                                <span class="text-green-600">-${{ number_format($discount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Delivery Fee</span>
                                <span>${{ number_format($delivery_fee, 2) }}</span>
                            </div>
                            <hr class="border-gray-200">
                            <div class="flex justify-between text-lg font-semibold text-gray-900">
                                <span>Total</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <a href="{{ route('checkout') }}" 
                           class="block w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-4 rounded-lg text-center transition-all duration-200 hover:scale-105">
                            <i class="fas fa-credit-card mr-2"></i>Proceed to Checkout
                        </a>

                        <!-- Security Notice -->
                        <div class="mt-4 text-center">
                            <div class="flex items-center justify-center text-xs text-gray-500">
                                <i class="fas fa-shield-alt mr-1"></i>
                                <span>Secure checkout with SSL encryption</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="text-center py-16">
                <div class="text-gray-300 text-8xl mb-6">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">Your cart is empty</h3>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">
                    Looks like you haven't added any medicines to your cart yet. Start shopping to find the medicines you need.
                </p>
                <a href="{{ route('medicines.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-medium rounded-lg transition-colors duration-200">
                    <i class="fas fa-pills mr-2"></i>Browse Medicines
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function applyVoucher() {
    const code = document.getElementById('voucher-code').value;
    const messageDiv = document.getElementById('voucher-message');
    
    if (!code) {
        messageDiv.textContent = 'Please enter a voucher code';
        messageDiv.className = 'text-xs mt-2 text-red-600';
        return;
    }
    
    fetch('/vouchers/apply', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            code: code,
            subtotal: {{ $subtotal }}
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageDiv.textContent = `Discount applied: $${data.discount.toFixed(2)}`;
            messageDiv.className = 'text-xs mt-2 text-green-600';
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            messageDiv.textContent = data.message;
            messageDiv.className = 'text-xs mt-2 text-red-600';
        }
    })
    .catch(error => {
        messageDiv.textContent = 'Error applying voucher';
        messageDiv.className = 'text-xs mt-2 text-red-600';
    });
}
</script>
@endsection