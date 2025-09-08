@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Header -->
            <div class="text-center">
                <div class="text-4xl font-bold text-teal-600 mb-2">
                    <i class="fas fa-pills mr-2"></i>Mednify
                </div>
                <h2 class="text-2xl font-semibold text-gray-900 mb-2">Create your account</h2>
                <p class="text-gray-600">Join Mednify and get your medicines delivered</p>
            </div>

            <!-- Registration Form -->
            <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input id="name" name="name" type="text" required 
                               class="input-field @error('name') border-red-500 @enderror" 
                               placeholder="Enter your full name" 
                               value="{{ old('name') }}">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input id="email" name="email" type="email" required 
                               class="input-field @error('email') border-red-500 @enderror" 
                               placeholder="Enter your email" 
                               value="{{ old('email') }}">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input id="password" name="password" type="password" required 
                               class="input-field @error('password') border-red-500 @enderror" 
                               placeholder="Create a password">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                               class="input-field" 
                               placeholder="Confirm your password">
                    </div>
                    
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Account Type</label>
                        <select name="role" required 
                                class="input-field @error('role') border-red-500 @enderror">
                            <option value="">Select account type</option>
                            <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Customer</option>
                            <option value="pharmacist" {{ old('role') === 'pharmacist' ? 'selected' : '' }}>Pharmacist</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-600 mr-2 mt-0.5"></i>
                            <div class="text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <div>
                    <button type="submit" class="btn-primary w-full">
                        <i class="fas fa-user-plus mr-2"></i>Create Account
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="font-medium text-teal-600 hover:text-teal-500 transition-colors duration-200">
                            Sign in here
                        </a>
                    </p>
                </div>
            </form>
        </div>
        
        <!-- Account Type Info -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Account Types</h3>
            <div class="space-y-3 text-sm">
                <div class="flex items-start">
                    <i class="fas fa-user text-teal-600 mr-3 mt-0.5"></i>
                    <div>
                        <div class="font-medium text-gray-900">Customer</div>
                        <div class="text-gray-600">Browse medicines, place orders, and get delivery</div>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-user-md text-teal-600 mr-3 mt-0.5"></i>
                    <div>
                        <div class="font-medium text-gray-900">Pharmacist</div>
                        <div class="text-gray-600">Review prescriptions and manage orders</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection