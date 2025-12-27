<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamora Photo - {{ $title ?? 'Home' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-600 to-blue-800 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-copy text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-blue-800">Tamora Photo</h1>
                        <p class="text-xs text-gray-600">Print & Stationery</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('user.home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200 {{ request()->routeIs('user.home') ? 'text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ route('user.services') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200 {{ request()->routeIs('user.services') ? 'text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-print mr-2"></i>Jasa Print
                    </a>
                    <a href="{{ route('user.products') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200 {{ request()->routeIs('user.products') ? 'text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-box mr-2"></i>Produk
                    </a>
                    @auth
                    <a href="{{ route('user.cart.index') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200 {{ request()->routeIs('user.cart.*') ? 'text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-shopping-cart mr-2"></i>Keranjang
                        @if(Auth::user()->carts()->count() > 0)
                        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">
                            {{ Auth::user()->carts()->count() }}
                        </span>
                        @endif
                    </a>
                    <a href="{{ route('user.orders.index') }}" class="text-gray-700 hover:text-blue-600 font-medium transition duration-200 {{ request()->routeIs('user.orders.*') ? 'text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-receipt mr-2"></i>Pesanan
                    </a>
                    @endauth
                </nav>

                <!-- Auth Links -->
                <div class="flex items-center space-x-4">
                    @auth
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-600">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <a href="{{ route('user.logout') }}" 
                           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </a>
                    </div>
                    @else
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('user.login') }}" 
                           class="text-blue-600 hover:text-blue-700 font-medium transition duration-200">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="{{ route('user.register') }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 transform hover:scale-105">
                            <i class="fas fa-user-plus mr-2"></i>Daftar
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Menu Button -->
    <button id="mobileMenuButton" class="md:hidden fixed bottom-4 right-4 z-50 bg-blue-600 text-white p-4 rounded-full shadow-lg">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden fixed inset-0 bg-white z-40 transform translate-y-full transition-transform duration-300">
        <div class="p-6">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-xl font-bold text-blue-800">Menu</h2>
                <button id="closeMobileMenu" class="text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <nav class="space-y-4">
                <a href="{{ route('user.home') }}" class="block py-3 px-4 bg-blue-50 text-blue-600 rounded-lg font-medium">
                    <i class="fas fa-home mr-3"></i>Home
                </a>
                <a href="{{ route('user.services') }}" class="block py-3 px-4 text-gray-700 hover:bg-blue-50 rounded-lg font-medium">
                    <i class="fas fa-print mr-3"></i>Jasa Print
                </a>
                <a href="{{ route('user.products') }}" class="block py-3 px-4 text-gray-700 hover:bg-blue-50 rounded-lg font-medium">
                    <i class="fas fa-box mr-3"></i>Produk
                </a>
                @auth
                <a href="{{ route('user.cart.index') }}" class="block py-3 px-4 text-gray-700 hover:bg-blue-50 rounded-lg font-medium">
                    <i class="fas fa-shopping-cart mr-3"></i>Keranjang
                    @if(Auth::user()->carts()->count() > 0)
                    <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-2">
                        {{ Auth::user()->carts()->count() }}
                    </span>
                    @endif
                </a>
                <a href="{{ route('user.orders.index') }}" class="block py-3 px-4 text-gray-700 hover:bg-blue-50 rounded-lg font-medium">
                    <i class="fas fa-receipt mr-3"></i>Pesanan
                </a>
                @endauth
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-copy text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-blue-800">Tamora Photo</h3>
                            <p class="text-gray-600">Solusi printing dan stationery terpercaya</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Menyediakan berbagai jasa printing dan produk stationery dengan kualitas terbaik 
                        dan harga terjangkau.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-blue-600 transition duration-200">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-600 transition duration-200">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-600 transition duration-200">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </a>
                    </div>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Kontak Kami</h4>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-blue-600"></i>
                            <span class="text-gray-600">Jl. Pahlawan, Bandar Labuhan, Kec. Tj. Morawa, Kabupaten Deli Serdang, Sumatera Utara 20362</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-blue-600"></i>
                            <span class="text-gray-600">0856-9640-2120</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-blue-600"></i>
                            <span class="text-gray-600">tamoraphoto@gmail.com</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-clock text-blue-600"></i>
                            <span class="text-gray-600">08:00 - 17:00 WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Quick Links</h4>
                    <div class="space-y-2">
                        <a href="{{ route('user.home') }}" class="block text-gray-600 hover:text-blue-600 transition duration-200">Home</a>
                        <a href="{{ route('user.services') }}" class="block text-gray-600 hover:text-blue-600 transition duration-200">Jasa Print</a>
                        <a href="{{ route('user.products') }}" class="block text-gray-600 hover:text-blue-600 transition duration-200">Produk</a>
                        <a href="{{ route('user.cart.index') }}" class="block text-gray-600 hover:text-blue-600 transition duration-200">Keranjang</a>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-200 mt-8 pt-8 text-center">
                <p class="text-gray-600">
                    &copy; 2025 Tamora Photo. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Notifications -->
    @if(session('success'))
    <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-2xl z-50 animate-bounce-in" id="alert">
        <div class="flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-xl shadow-2xl z-50 animate-bounce-in" id="error">
        <div class="flex items-center space-x-2">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    </div>
    @endif

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMobileMenu = document.getElementById('closeMobileMenu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.remove('translate-y-full');
        });

        closeMobileMenu.addEventListener('click', () => {
            mobileMenu.classList.add('translate-y-full');
        });

        // Auto hide alerts
        setTimeout(() => {
            const alert = document.getElementById('alert');
            const error = document.getElementById('error');
            if (alert) alert.remove();
            if (error) error.remove();
        }, 5000);
    </script>

    <style>
        @keyframes bounce-in {
            0% { transform: translateY(-100px); opacity: 0; }
            60% { transform: translateY(10px); opacity: 1; }
            100% { transform: translateY(0); }
        }
        .animate-bounce-in {
            animation: bounce-in 0.6s ease-out;
        }
    </style>

    @yield('scripts')
</body>
</html>