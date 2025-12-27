@extends('layouts.user')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="text-center mb-16">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
            Solusi Printing & Stationery Terpercaya
        </h1>
        <p class="text-xl text-blue-100 mb-8">
            Cetak dokumen berkualitas dengan harga terjangkau. Berbagai jasa printing dan produk stationery tersedia.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.services') }}" 
               class="bg-white text-blue-600 hover:bg-blue-50 font-bold py-4 px-8 rounded-xl transition duration-200 transform hover:scale-105 shadow-lg">
                <i class="fas fa-print mr-2"></i>Jasa Print
            </a>
            <a href="{{ route('user.products') }}" 
               class="bg-blue-500 hover:bg-blue-400 text-white font-bold py-4 px-8 rounded-xl transition duration-200 transform hover:scale-105 shadow-lg border border-blue-400">
                <i class="fas fa-box mr-2"></i>Produk Stationery
            </a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="mb-16">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-white">Jasa Printing</h2>
        <a href="{{ route('user.services') }}" class="text-blue-100 hover:text-white font-semibold">
            Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($services as $service)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
            @if($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                <i class="fas fa-print text-white text-4xl"></i>
            </div>
            @endif
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $service->name }}</h3>
                <p class="text-gray-600 mb-4 line-clamp-2">{{ $service->description }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                    <a href="{{ route('user.services') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Products Section -->
<section class="mb-16">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-white">Produk Stationery</h2>
        <a href="{{ route('user.products') }}" class="text-blue-100 hover:text-white font-semibold">
            Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
            @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center">
                <i class="fas fa-box text-white text-4xl"></i>
            </div>
            @endif
            <div class="p-6">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-semibold text-gray-900">{{ $product->name }}</h3>
                    @if($product->stock > 0)
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        Stok: {{ $product->stock }}
                    </span>
                    @else
                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                        Habis
                    </span>
                    @endif
                </div>
                <p class="text-gray-600 mb-4 line-clamp-2">{{ $product->description }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-2xl font-bold text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @if($product->stock > 0)
                    <a href="{{ route('user.products') }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        Beli Sekarang
                    </a>
                    @else
                    <button disabled class="bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed">
                        Stok Habis
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Features Section -->
<section class="bg-white rounded-2xl shadow-lg p-8 mb-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Mengapa Memilih Kami?</h2>
        <p class="text-gray-600 text-lg">Layanan terbaik untuk semua kebutuhan printing dan stationery Anda</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-bolt text-blue-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Cepat & Tepat</h3>
            <p class="text-gray-600">Proses printing cepat dengan hasil yang rapi dan tepat waktu</p>
        </div>

        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-award text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Kualitas Terjamin</h3>
            <p class="text-gray-600">Menggunakan bahan berkualitas dengan hasil printing yang maksimal</p>
        </div>

        <div class="text-center">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-truck text-purple-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Gratis Ongkir</h3>
            <p class="text-gray-600">Gratis pengiriman untuk area tertentu dengan minimal pembelian</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="text-center">
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-2xl p-8 md:p-12">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
            Siap Mencetak Dokumen Anda?
        </h2>
        <p class="text-blue-100 text-lg mb-8">
            Upload file Anda sekarang dan dapatkan hasil printing berkualitas
        </p>
        <a href="{{ route('user.services') }}" 
           class="bg-white text-blue-600 hover:bg-blue-50 font-bold py-4 px-8 rounded-xl transition duration-200 transform hover:scale-105 shadow-lg inline-block">
            <i class="fas fa-upload mr-2"></i>Mulai Print Sekarang
        </a>
    </div>
</section>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection