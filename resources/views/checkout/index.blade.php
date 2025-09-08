@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
                    <p class="text-gray-600 mt-1">Complete your order and get your medicines delivered</p>
                </div>
                <a href="{{ route('cart.index') }}" class="text-teal-600 hover:text-teal-700 font-medium transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Cart
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Items -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Delivery Information -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-truck mr-2 text-teal-600"></i>Delivery Information
                    </h2>
                    
                    <form action="{{ route('orders.place') }}" method="post" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Address *</label>
                            <textarea name="delivery_address" required 
                                      placeholder="Enter your complete delivery address..."
                                      class="w-full rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500 h-24 resize-none"
                                      rows="3"></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Contact Phone *</label>
                                <input type="tel" name="contact_phone" required 
                                       placeholder="Your phone number"
                                       class="w-full rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Instructions</label>
                                <input type="text" name="delivery_instructions" 
                                       placeholder="Any special instructions?"
                                       class="w-full rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                                <div class="text-sm text-blue-800">
                                    <p class="font-medium mb-1">Delivery Information</p>
                                    <p>We'll deliver your medicines within 30-60 minutes to your specified address. Our delivery team will contact you when they're on the way.</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-shopping-bag mr-2 text-teal-600"></i>Order Items
                    </h2>
                    
                    <div class="space-y-4">
                        @foreach($items as $item)
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                <!-- Medicine Image -->
                                <div class="w-16 h-16 bg-gradient-to-br from-teal-50 to-teal-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    @if($item['medicine']?->image_path)
                                        <img src="{{ asset(str_replace('storage/app/public/', 'storage/', $item['medicine']->image_path)) }}" 
                                             alt="{{ $item['medicine']->name }}" 
                                             class="w-full h-full object-cover rounded-lg">
                                    @else
                                        <div class="text-teal-400 text-xl font-bold">{{ substr($item['medicine']?->name ?? 'M', 0, 2) }}</div>
                                    @endif
                                </div>

                                <!-- Medicine Details -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900">{{ $item['medicine']?->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $item['medicine']?->brand }} {{ $item['medicine']?->type ? '· '.$item['medicine']->type : '' }}</p>
                                    <p class="text-sm text-gray-500">Quantity: {{ $item['quantity'] }}</p>
                                </div>

                                <!-- Price -->
                                <div class="text-right">
                                    <div class="text-sm text-gray-500">${{ number_format($item['unit_price'], 2) }} each</div>
                                    <div class="font-bold text-lg text-teal-600">${{ number_format($item['line_total'], 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>
                    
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

                    <!-- Place Order Button -->
                    <button type="submit" form="checkout-form" 
                            class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 hover:scale-105 mb-4">
                        <i class="fas fa-credit-card mr-2"></i>Place Order
                    </button>

                    <!-- Security Notice -->
                    <div class="text-center">
                        <div class="flex items-center justify-center text-xs text-gray-500 mb-2">
                            <i class="fas fa-shield-alt mr-1"></i>
                            <span>Secure checkout with SSL encryption</span>
                        </div>
                        <div class="flex items-center justify-center text-xs text-gray-500">
                            <i class="fas fa-truck mr-1"></i>
                            <span>30-60 minute delivery</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for order placement -->
<form id="checkout-form" action="{{ route('orders.place') }}" method="post" class="hidden">
    @csrf
    <input type="hidden" name="delivery_address" id="delivery_address">
    <input type="hidden" name="contact_phone" id="contact_phone">
    <input type="hidden" name="delivery_instructions" id="delivery_instructions">
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const checkoutForm = document.getElementById('checkout-form');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const deliveryAddress = form.querySelector('textarea[name="delivery_address"]').value;
        const contactPhone = form.querySelector('input[name="contact_phone"]').value;
        const deliveryInstructions = form.querySelector('input[name="delivery_instructions"]').value;
        
        // Validate required fields
        if (!deliveryAddress.trim()) {
            alert('Please enter your delivery address');
            return;
        }
        
        if (!contactPhone.trim()) {
            alert('Please enter your contact phone number');
            return;
        }
        
        // Set hidden form values
        document.getElementById('delivery_address').value = deliveryAddress;
        document.getElementById('contact_phone').value = contactPhone;
        document.getElementById('delivery_instructions').value = deliveryInstructions;
        
        // Submit the order
        checkoutForm.submit();
    });
});
</script>
@endsection