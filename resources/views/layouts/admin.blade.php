<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Fotocopy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-600 to-blue-800 min-h-screen">
    @if(session('admin_logged_in'))
    <!-- Mobile Menu Button -->
    <button id="mobileMenuButton" class="lg:hidden fixed top-4 left-4 z-50 p-2 bg-white rounded-lg shadow-lg">
        <i class="fas fa-bars text-blue-600"></i>
    </button>

    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-40">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-copy text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-blue-800">Admin Fotocopy Tamora </h1>
                    <p class="text-xs text-gray-600">Welcome, {{ session('admin_name') }}</p>
                </div>
            </div>
        </div>
        
        <nav class="mt-6 px-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 py-3 px-4 rounded-lg mb-2 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 py-3 px-4 rounded-lg mb-2 {{ request()->routeIs('admin.products.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-boxes w-5"></i>
                <span>Produk & Jasa</span>
            </a>
            
            <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 py-3 px-4 rounded-lg mb-2 {{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-shopping-cart w-5"></i>
                <span>Pesanan</span>
            </a>
            
            <a href="{{ route('admin.finance.report') }}" class="flex items-center space-x-3 py-3 px-4 rounded-lg mb-2 {{ request()->routeIs('admin.finance.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Laporan Keuangan</span>
            </a>
            
            <a href="{{ route('admin.logout') }}" class="flex items-center space-x-3 py-3 px-4 rounded-lg mt-8 text-red-600 hover:bg-red-50 border-t pt-4">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Overlay for mobile -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden hidden"></div>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen p-4 lg:p-6">
        <div class="bg-white rounded-2xl shadow-xl p-4 lg:p-6 min-h-[calc(100vh-2rem)]">
            @yield('content')
        </div>
    </div>
    @else
    @yield('content')
    @endif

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
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        mobileMenuButton.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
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
</body>
</html>