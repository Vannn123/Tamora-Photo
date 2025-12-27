@extends('layouts.user')

@section('title', 'Produk Stationery')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Produk Stationery</h1>
    <p class="text-blue-100">Berbagai alat tulis dan perlengkapan kantor berkualitas</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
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
                    Jumlah : {{ $product->stock }}
                </span>
                @else
                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                    Habis
                </span>
                @endif
            </div>
            
            <p class="text-gray-600 mb-4 line-clamp-2">{{ $product->description }}</p>
            
            <div class="flex justify-between items-center mb-4">
                <span class="text-2xl font-bold text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>

            @auth
                @if($product->stock > 0)
                <form method="POST" action="{{ route('user.cart.store') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    
                    <button type="submit" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105 flex items-center justify-center space-x-2">
                        <i class="fas fa-cart-plus"></i>
                        <span>Tambah ke Keranjang</span>
                    </button>
                </form>
                @else
                <button disabled 
                        class="w-full bg-gray-400 text-white font-bold py-3 px-4 rounded-lg cursor-not-allowed flex items-center justify-center space-x-2">
                    <i class="fas fa-times"></i>
                    <span>Stok Habis</span>
                </button>
                @endif
            @else
            <a href="{{ route('user.login') }}" 
               class="w-full bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                <i class="fas fa-sign-in-alt"></i>
                <span>Login untuk Membeli</span>
            </a>
            @endauth
        </div>
    </div>
    @endforeach
</div>

@if($products->isEmpty())
<div class="text-center py-12">
    <div class="text-gray-400 mb-4">
        <i class="fas fa-box-open text-6xl"></i>
    </div>
    <h3 class="text-xl font-semibold text-white mb-2">Belum ada produk</h3>
    <p class="text-blue-100">Produk stationery akan segera tersedia</p>
</div>
@endif

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection