@extends('layouts.app')

@section('title', 'Browse Medicines')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-teal-600 to-teal-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">Find Your Medicine</h1>
                <p class="text-xl text-teal-100 mb-8">Browse our comprehensive catalog of medicines and health products</p>
                
                <!-- Search Bar -->
                <form method="get" class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" 
                               placeholder="Search medicines, brands, or conditions..." 
                               class="w-full px-6 py-4 text-gray-900 rounded-xl border-0 shadow-lg focus:ring-2 focus:ring-teal-300 focus:outline-none text-lg">
                        <button type="submit" class="absolute right-2 top-2 bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filters</h3>
                    
                    <form method="get" class="space-y-6">
                        <!-- Category Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select name="category" class="w-full rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" @selected(request('category')===$category->slug)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brand Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                            <input type="text" name="brand" value="{{ request('brand') }}" 
                                   placeholder="Enter brand name" 
                                   class="w-full rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                        </div>

                        <!-- Type Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                            <input type="text" name="type" value="{{ request('type') }}" 
                                   placeholder="Enter medicine type" 
                                   class="w-full rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                        </div>

                        <!-- Price Range -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" step="0.01" name="min_price" value="{{ request('min_price') }}" 
                                       placeholder="Min" 
                                       class="rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                <input type="number" step="0.01" name="max_price" value="{{ request('max_price') }}" 
                                       placeholder="Max" 
                                       class="rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                            </div>
                        </div>

                        <!-- Prescription Only -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="prescription_only" value="1" 
                                       @checked(request('prescription_only')) 
                                       class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                                <span class="ml-2 text-sm text-gray-700">Prescription Required Only</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                            Apply Filters
                        </button>
                        
                        <a href="{{ route('medicines.index') }}" class="block w-full text-center text-gray-500 hover:text-gray-700 text-sm transition-colors duration-200">
                            Clear All Filters
                        </a>
                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if($medicines->count() > 0)
                    <!-- Results Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-900">Medicines</h2>
                            <p class="text-gray-600">{{ $medicines->total() }} results found</p>
                        </div>
                    </div>

                    <!-- Medicine Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($medicines as $medicine)
                            <div class="medicine-card bg-white rounded-xl shadow-md overflow-hidden group">
                                <a href="{{ route('medicines.show', $medicine) }}" class="block">
                                    <div class="aspect-square bg-gradient-to-br from-teal-50 to-teal-100 relative overflow-hidden">
                                        @if($medicine->image_path)
                                            <img src="{{ asset(str_replace('storage/app/public/', 'storage/', $medicine->image_path)) }}" 
                                                 alt="{{ $medicine->name }}" 
                                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                        @else
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <div class="text-teal-400 text-4xl font-bold">{{ substr($medicine->name, 0, 2) }}</div>
                                            </div>
                                        @endif
                                        
                                        <!-- Category Badge -->
                                        @if($medicine->category)
                                            <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-teal-600 text-xs font-medium px-2 py-1 rounded-full">
                                                {{ $medicine->category->name }}
                                            </div>
                                        @endif
                                        
                                        <!-- Prescription Badge -->
                                        @if($medicine->is_prescription_only)
                                            <div class="absolute top-3 right-3 bg-yellow-500 text-white text-xs font-medium px-2 py-1 rounded-full">
                                                <i class="fas fa-prescription-bottle-alt mr-1"></i>Rx
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                
                                <div class="p-4">
                                    <a href="{{ route('medicines.show', $medicine) }}" class="block">
                                        <h3 class="font-semibold text-gray-900 text-lg mb-1 group-hover:text-teal-600 transition-colors duration-200">
                                            {{ $medicine->name }}
                                        </h3>
                                        <p class="text-sm text-gray-500 mb-2">{{ $medicine->brand }} {{ $medicine->type ? '· '.$medicine->type : '' }}</p>
                                    </a>
                                    
                                    <div class="flex items-center justify-between mt-4">
                                        <div class="text-teal-600 font-bold text-xl">${{ number_format($medicine->price, 2) }}</div>
                                        <form action="{{ route('cart.add', $medicine) }}" method="post" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white p-2 rounded-lg transition-all duration-200 hover:scale-105 group">
                                                <i class="fas fa-cart-plus"></i>
                                                <span class="ml-1 hidden group-hover:inline">Add to Cart</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8 flex justify-center">
                        {{ $medicines->links() }}
                    </div>

                @else
                    <!-- Empty State -->
                    <div class="text-center py-16">
                        <div class="text-gray-300 text-8xl mb-6">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-4">No medicines found</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">
                            We couldn't find any medicines matching your search criteria. Try adjusting your filters or browse all medicines.
                        </p>
                        <a href="{{ route('medicines.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-medium rounded-lg transition-colors duration-200">
                            <i class="fas fa-list mr-2"></i>View All Medicines
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection