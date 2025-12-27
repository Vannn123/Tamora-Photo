@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Detail Pesanan</h1>
                <p class="text-blue-100">No. Pesanan: {{ $order->order_number }}</p>
            </div>
            <div class="flex space-x-3 mt-4 lg:mt-0">
                <!-- Tombol Download Struk -->
                <a href="{{ route('user.orders.invoice', $order->id) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200 flex items-center space-x-2"
                   target="_blank">
                    <i class="fas fa-receipt"></i>
                    <span>Download Struk</span>
                </a>
                <!-- Tombol Kembali -->
                <a href="{{ route('user.orders.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200 flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Status Timeline -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Status Pesanan</h2>
                
                <div class="space-y-4">
                    @php
                        $steps = [
                            'pending' => ['Menunggu Pembayaran', 'fa-clock', 'yellow'],
                            'paid' => ['Pembayaran Diterima', 'fa-credit-card', 'blue'],
                            'processing' => ['Sedang Diproses', 'fa-cog', 'purple'],
                            'completed' => ['Pesanan Selesai', 'fa-check', 'green']
                        ];
                        
                        $currentStep = array_search($order->status, array_keys($steps));
                    @endphp

                    @foreach($steps as $status => [$label, $icon, $color])
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center 
                                {{ $loop->index <= $currentStep 
                                    ? 'bg-' . $color . '-500 text-white' 
                                    : 'bg-gray-200 text-gray-400' }}">
                                <i class="fas {{ $icon }}"></i>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900 {{ $loop->index <= $currentStep ? 'text-' . $color . '-600' : 'text-gray-500' }}">
                                {{ $label }}
                            </p>
                            @if($loop->index <= $currentStep)
                            <p class="text-sm text-gray-500">
                                @if($status === 'pending')
                                Menunggu konfirmasi pembayaran
                                @elseif($status === 'paid')
                                Pembayaran telah diverifikasi
                                @elseif($status === 'processing')
                                Pesanan sedang diproses
                                @else
                                Pesanan telah selesai
                                @endif
                            </p>
                            @endif
                        </div>
                        @if($loop->index < count($steps) - 1)
                        <div class="flex-shrink-0 w-8 h-0.5 {{ $loop->index < $currentStep ? 'bg-' . $color . '-500' : 'bg-gray-200' }}"></div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Items Pesanan</h2>
                
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                        @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" 
                             class="w-16 h-16 object-cover rounded-lg">
                        @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-{{ $item->product->type === 'jasa' ? 'print' : 'box' }} text-gray-400"></i>
                        </div>
                        @endif
                        
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">{{ $item->product->name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ $item->product->type === 'jasa' ? 'Jasa Print' : 'Produk Stationery' }}
                            </p>
                            
                            @if($item->product->type === 'jasa')
                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                @if($item->paper_size)
                                <p>Ukuran Kertas: {{ $item->paper_size }}</p>
                                @endif
                                @if($item->page_count > 1)
                                <p>Jumlah Halaman: {{ $item->page_count }} lembar</p>
                                @endif
                                @if($item->binding)
                                <p class="text-green-600">+ Jilid Dokumen</p>
                                @endif
                                @if($item->file_path)
                                <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-download mr-1"></i>Download File
                                </a>
                                @endif
                            </div>
                            @endif
                        </div>
                        
                        <div class="text-right">
                            <p class="text-lg font-semibold text-gray-900">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="space-y-6">
            <!-- Order Information -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Pesanan</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">No. Pesanan</span>
                        <span class="font-semibold text-gray-900">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal</span>
                        <span class="font-semibold text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status</span>
                        @php
                            $statusConfig = [
                                'pending' => ['bg-yellow-100 text-yellow-800', 'fa-clock'],
                                'paid' => ['bg-blue-100 text-blue-800', 'fa-credit-card'],
                                'processing' => ['bg-purple-100 text-purple-800', 'fa-cog'],
                                'completed' => ['bg-green-100 text-green-800', 'fa-check'],
                                'cancelled' => ['bg-red-100 text-red-800', 'fa-times']
                            ];
                            [$bgColor, $icon] = $statusConfig[$order->status] ?? ['bg-gray-100 text-gray-800', 'fa-question'];
                        @endphp
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $bgColor }}">
                            <i class="fas {{ $icon }} mr-1"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Pengiriman</span>
                        <span class="font-semibold text-gray-900 capitalize">
                            {{ $order->delivery_type === 'delivery' ? 'Diantar' : 'Ambil di Toko' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Pembayaran</span>
                        <span class="font-semibold text-gray-900 capitalize">
                            {{ $order->payment_method === 'cod' ? 'COD' : $order->payment_method }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status Bayar</span>
                        <span class="font-semibold {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Menunggu' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Biaya</h2>
                
                <div class="space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($order->delivery_fee > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="border-t border-gray-200 pt-2">
                        <div class="flex justify-between text-lg font-bold text-gray-900">
                            <span>Total</span>
                            <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Information -->
            @if($order->delivery_type === 'delivery' && $order->delivery_address)
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                <p class="text-gray-600">{{ $order->delivery_address }}</p>
            </div>
            @endif

            <!-- Actions -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Aksi</h2>
                <div class="space-y-3">
                    <!-- Tombol Download Struk (dalam panel aksi juga) -->
                    <a href="{{ route('user.orders.invoice', $order->id) }}" 
                       class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2"
                       target="_blank">
                        <i class="fas fa-receipt"></i>
                        <span>Download Struk</span>
                    </a>
                    
                    @if($order->status === 'pending' && $order->payment_method !== 'cod')
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                        <i class="fas fa-credit-card"></i>
                        <span>Bayar Sekarang</span>
                    </button>
                    <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                        <i class="fas fa-times"></i>
                        <span>Batalkan Pesanan</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection