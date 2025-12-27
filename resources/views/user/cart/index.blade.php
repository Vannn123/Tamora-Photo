@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Keranjang Belanja</h1>
        <p class="text-blue-100">Review dan kelola items dalam keranjang Anda</p>
    </div>

    @if($cartItems->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">Items Keranjang</h2>
                    <span class="text-gray-600">{{ $cartItems->count() }} items</span>
                </div>

                <div class="space-y-6">
                    @foreach($cartItems as $item)
                    <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition duration-200">
                        <!-- Product Image -->
                        <div class="flex-shrink-0">
                            @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" 
                                 class="w-20 h-20 object-cover rounded-lg">
                            @else
                            <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-{{ $item->product->type === 'jasa' ? 'print' : 'box' }} text-gray-400"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Product Details -->
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $item->product->name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ $item->product->type === 'jasa' ? 'Jasa Print' : 'Produk Stationery' }}
                            </p>
                            
                            @if($item->product->type === 'jasa')
                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                @if($item->paper_size)
                                <p>Ukuran: {{ $item->paper_size }}</p>
                                @endif
                                @if($item->page_count > 1)
                                <p>Halaman: {{ $item->page_count }} lembar</p>
                                @endif
                                @if($item->binding)
                                <p class="text-green-600">+ Jilid Dokumen</p>
                                @endif
                                @if($item->print_notes)
                                <p class="text-blue-600">Catatan: {{ $item->print_notes }}</p>
                                @endif
                            </div>
                            @endif
                        </div>

                        <!-- Price and Quantity -->
                        <div class="text-right">
                            <p class="text-lg font-bold text-gray-900">
                                Rp {{ number_format($item->total_price, 0, ',', '.') }}
                            </p>
                            
                            @if($item->product->type === 'barang')
                            <div class="flex items-center space-x-2 mt-2">
                                <form method="POST" action="{{ route('user.cart.update', $item) }}" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PUT')
                                    <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()" 
                                            class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center hover:bg-gray-300 transition duration-200">
                                        <i class="fas fa-minus text-gray-600"></i>
                                    </button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" 
                                           class="w-12 text-center border border-gray-300 rounded-lg py-1">
                                    <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()" 
                                            class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center hover:bg-gray-300 transition duration-200">
                                        <i class="fas fa-plus text-gray-600"></i>
                                    </button>
                                    <button type="submit" class="ml-2 text-blue-600 hover:text-blue-800 transition duration-200">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                            <p class="text-sm text-gray-600 mt-1">Qty: {{ $item->quantity }}</p>
                            @endif

                            <!-- Remove Button -->
                            <form method="POST" action="{{ route('user.cart.destroy', $item) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-800 transition duration-200 flex items-center space-x-1 text-sm">
                                    <i class="fas fa-trash"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Biaya Pengiriman</span>
                        <span class="text-green-600">Gratis*</span>
                    </div>
                    <div class="flex justify-between text-gray-600 text-sm">
                        <span>*Gratis ongkir untuk 5km pertama</span>
                    </div>
                    <div class="border-t border-gray-200 pt-3">
                        <div class="flex justify-between text-lg font-semibold text-gray-900">
                            <span>Total</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                        <div class="text-sm text-blue-800">
                            <p>Minimal belanja untuk COD: Rp 10.000</p>
                            <p class="mt-1">Gratis ongkir untuk jarak ≤ 5km</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('user.orders.checkout') }}" 
                   class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-lg transition duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center space-x-2">
                    <i class="fas fa-credit-card"></i>
                    <span>Lanjut ke Checkout</span>
                </a>

                <a href="{{ route('user.products') }}" 
                   class="w-full bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition duration-200 mt-3 flex items-center justify-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Lanjut Belanja</span>
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
        <div class="text-gray-400 mb-4">
            <i class="fas fa-shopping-cart text-6xl"></i>
        </div>
        <h3 class="text-2xl font-semibold text-gray-900 mb-2">Keranjang Kosong</h3>
        <p class="text-gray-600 mb-6">Belum ada items dalam keranjang belanja Anda</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.services') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 transform hover:scale-105">
                <i class="fas fa-print mr-2"></i>Jasa Print
            </a>
            <a href="{{ route('user.products') }}" 
               class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 transform hover:scale-105">
                <i class="fas fa-box mr-2"></i>Produk Stationery
            </a>
        </div>
    </div>
    @endif
</div>

@if($cartItems->count() > 0)
<script>
    // Quantity adjustment functions
    function decreaseQuantity(button) {
        const input = button.parentNode.querySelector('input[type=number]');
        if (input.value > 1) {
            input.stepDown();
            // Auto submit form
            button.parentNode.parentNode.submit();
        }
    }

    function increaseQuantity(button) {
        const input = button.parentNode.querySelector('input[type=number]');
        input.stepUp();
        // Auto submit form
        button.parentNode.parentNode.submit();
    }
</script>
@endif
@endsection