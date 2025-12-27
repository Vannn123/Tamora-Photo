@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Pesanan Saya</h1>
        <p class="text-blue-100">Lihat riwayat dan status pesanan Anda</p>
    </div>

    @if($orders->count() > 0)
    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
            <!-- Order Header -->
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center space-x-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $order->order_number }}</h3>
                            <p class="text-sm text-gray-600">{{ $order->created_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4 mt-2 lg:mt-0">
                        @php
                            $statusConfig = [
                                'pending' => ['bg-yellow-100 text-yellow-800', 'fa-clock', 'Menunggu'],
                                'paid' => ['bg-blue-100 text-blue-800', 'fa-credit-card', 'Dibayar'],
                                'processing' => ['bg-purple-100 text-purple-800', 'fa-cog', 'Diproses'],
                                'completed' => ['bg-green-100 text-green-800', 'fa-check', 'Selesai'],
                                'cancelled' => ['bg-red-100 text-red-800', 'fa-times', 'Dibatalkan']
                            ];
                            [$bgColor, $icon, $statusText] = $statusConfig[$order->status] ?? ['bg-gray-100 text-gray-800', 'fa-question', 'Unknown'];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $bgColor }}">
                            <i class="fas {{ $icon }} mr-2"></i>
                            {{ $statusText }}
                        </span>
                        
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                            <i class="fas fa-{{ $order->delivery_type === 'delivery' ? 'truck' : 'store' }} mr-2"></i>
                            {{ $order->delivery_type === 'delivery' ? 'Diantar' : 'Ambil di Toko' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center space-x-4">
                        @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" 
                             class="w-16 h-16 object-cover rounded-lg">
                        @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-{{ $item->product->type === 'jasa' ? 'print' : 'box' }} text-gray-400"></i>
                        </div>
                        @endif
                        
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-gray-900">{{ $item->product->name }}</h4>
                            <p class="text-gray-600 text-sm">
                                @if($item->product->type === 'jasa')
                                    @if($item->paper_size)
                                    {{ $item->paper_size }} - 
                                    @endif
                                    {{ $item->page_count }} lembar
                                    @if($item->binding)
                                    + Jilid
                                    @endif
                                @else
                                    Qty: {{ $item->quantity }}
                                @endif
                            </p>
                        </div>
                        
                        <div class="text-right">
                            <p class="font-semibold text-gray-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-600">
                            <p>Metode Pembayaran: 
                                <span class="font-semibold capitalize">
                                    {{ $order->payment_method === 'cod' ? 'COD' : $order->payment_method }}
                                </span>
                            </p>
                            <p class="mt-1">Status Pembayaran: 
                                <span class="font-semibold {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ $order->payment_status === 'paid' ? 'Lunas' : 'Menunggu' }}
                                </span>
                            </p>
                        </div>
                        
                        <div class="text-right">
                            @if($order->delivery_fee > 0)
                            <p class="text-sm text-gray-600">Ongkos Kirim: Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</p>
                            @endif
                            <p class="text-lg font-bold text-gray-900">
                                Total: Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                    <a href="{{ route('user.orders.show', $order) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                        <i class="fas fa-eye"></i>
                        <span>Lihat Detail</span>
                    </a>
                    
                    @if($order->status === 'pending' && $order->payment_method !== 'cod')
                    <div class="flex space-x-3">
                        <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200 flex items-center space-x-2">
                            <i class="fas fa-credit-card"></i>
                            <span>Bayar Sekarang</span>
                        </button>
                        <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200 flex items-center space-x-2">
                            <i class="fas fa-times"></i>
                            <span>Batalkan</span>
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
        <div class="text-gray-400 mb-4">
            <i class="fas fa-receipt text-6xl"></i>
        </div>
        <h3 class="text-2xl font-semibold text-gray-900 mb-2">Belum Ada Pesanan</h3>
        <p class="text-gray-600 mb-6">Anda belum memiliki pesanan</p>
        <a href="{{ route('user.services') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 transform hover:scale-105 inline-block">
            <i class="fas fa-print mr-2"></i>Mulai Print Sekarang
        </a>
    </div>
    @endif
</div>
@endsection