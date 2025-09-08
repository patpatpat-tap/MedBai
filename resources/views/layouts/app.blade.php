<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mednify') }} - @yield('title', 'Online Pharmacy Delivery')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        'teal': {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Styles -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { opacity: 1; transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        .slide-up { animation: slideUp 0.5s ease-out; }
        .bounce-in { animation: bounceIn 0.6s ease-out; }
        
        .medicine-card {
            transition: all 0.3s ease;
        }
        
        .medicine-card:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .btn-primary {
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            transform: scale(1.05);
        }
        
        .btn-primary:active {
            transform: scale(0.95);
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-md border-b border-gray-100 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('medicines.index') }}" class="text-2xl font-bold text-teal-600 hover:text-teal-700 transition-colors duration-200">
                            <i class="fas fa-pills mr-2"></i>Mednify
                        </a>
                    </div>

                    <div class="flex items-center space-x-6">
                        @auth
                            @if(auth()->user()->isPharmacist())
                                <a href="{{ route('pharmacist.dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-teal-600 transition-colors duration-200 flex items-center">
                                    <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                                </a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-medium text-gray-700 hover:text-teal-600 transition-colors duration-200 flex items-center">
                                    <i class="fas fa-sign-out-alt mr-1"></i>Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-teal-600 transition-colors duration-200 flex items-center">
                                <i class="fas fa-sign-in-alt mr-1"></i>Login
                            </a>
                            <a href="{{ route('register') }}" class="text-sm font-medium text-gray-700 hover:text-teal-600 transition-colors duration-200 flex items-center">
                                <i class="fas fa-user-plus mr-1"></i>Register
                            </a>
                        @endauth
                        <a href="{{ route('cart.index') }}" class="text-sm font-medium text-gray-700 hover:text-teal-600 transition-colors duration-200 flex items-center relative">
                            <i class="fas fa-shopping-cart mr-1"></i>Cart
                            @if(session('cart'))
                                <span class="absolute -top-2 -right-2 bg-teal-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ count(session('cart')) }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-100 mt-16">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="text-2xl font-bold text-teal-600 mb-4">
                        <i class="fas fa-pills mr-2"></i>Mednify
                    </div>
                    <p class="text-gray-500 text-sm mb-2">&copy; {{ date('Y') }} Mednify. All rights reserved.</p>
                    <p class="text-gray-400 text-xs">Your trusted online pharmacy delivery service.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
            
            // Enhanced form loading states
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
                        
                        // Re-enable after 5 seconds as fallback
                        setTimeout(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        }, 5000);
                    }
                });
            });
            
            // Add fade-in animation to cards
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            
            // Observe all medicine cards and other elements
            document.querySelectorAll('.medicine-card, .card, .card-hover').forEach(el => {
                observer.observe(el);
            });
            
            // Add hover effects to buttons
            document.querySelectorAll('button, .btn-primary, .btn-secondary').forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-1px)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Add loading skeleton for images
            document.querySelectorAll('img').forEach(img => {
                img.addEventListener('load', function() {
                    this.classList.add('fade-in');
                });
                
                img.addEventListener('error', function() {
                    this.style.display = 'none';
                    const fallback = this.parentElement.querySelector('.fallback-icon');
                    if (fallback) {
                        fallback.style.display = 'flex';
                    }
                });
            });
            
            // Add quantity controls functionality
            document.querySelectorAll('.quantity-control').forEach(control => {
                const input = control.querySelector('input[type="number"]');
                const decreaseBtn = control.querySelector('.decrease-btn');
                const increaseBtn = control.querySelector('.increase-btn');
                
                if (decreaseBtn) {
                    decreaseBtn.addEventListener('click', () => {
                        const currentValue = parseInt(input.value);
                        if (currentValue > 1) {
                            input.value = currentValue - 1;
                            input.dispatchEvent(new Event('change'));
                        }
                    });
                }
                
                if (increaseBtn) {
                    increaseBtn.addEventListener('click', () => {
                        const currentValue = parseInt(input.value);
                        input.value = currentValue + 1;
                        input.dispatchEvent(new Event('change'));
                    });
                }
            });
            
            // Add search functionality with debouncing
            const searchInputs = document.querySelectorAll('input[type="search"], input[name="q"]');
            searchInputs.forEach(input => {
                let timeout;
                input.addEventListener('input', function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        // Add loading state
                        this.style.opacity = '0.7';
                        setTimeout(() => {
                            this.style.opacity = '1';
                        }, 300);
                    }, 300);
                });
            });
            
            // Add cart animation
            window.addToCart = function(medicineId) {
                const button = document.querySelector(`[data-medicine-id="${medicineId}"]`);
                if (button) {
                    button.classList.add('animate-pulse');
                    setTimeout(() => {
                        button.classList.remove('animate-pulse');
                    }, 1000);
                }
            };
            
            // Add notification system
            window.showNotification = function(message, type = 'success') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;
                
                if (type === 'success') {
                    notification.classList.add('bg-green-500', 'text-white');
                } else if (type === 'error') {
                    notification.classList.add('bg-red-500', 'text-white');
                } else if (type === 'warning') {
                    notification.classList.add('bg-yellow-500', 'text-white');
                }
                
                notification.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : 'exclamation'} mr-2"></i>
                        <span>${message}</span>
                    </div>
                `;
                
                document.body.appendChild(notification);
                
                // Animate in
                setTimeout(() => {
                    notification.classList.remove('translate-x-full');
                }, 100);
                
                // Remove after 3 seconds
                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => {
                        if (document.body.contains(notification)) {
                            document.body.removeChild(notification);
                        }
                    }, 300);
                }, 3000);
            };
        });
    </script>
</body>
</html>
