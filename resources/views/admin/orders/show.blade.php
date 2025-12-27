@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Detail Pesanan</h1>
                <p class="text-gray-600 mt-2">No. Pesanan: <span class="font-mono font-semibold">{{ $order->order_number }}</span></p>
            </div>
            <div class="mt-4 lg:mt-0">
                <a href="{{ route('admin.orders.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200 flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Customer Information -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-user-circle mr-2 text-blue-500"></i>Informasi Customer
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-600">Nama Lengkap</label>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Nomor Telepon</label>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $order->customer_phone }}</p>
                    </div>
                </div>
                @if($order->note)
                <div class="mt-4 pt-4 border-t">
                    <label class="text-sm font-medium text-gray-600">Catatan Khusus</label>
                    <p class="mt-1 text-gray-800 bg-yellow-50 p-3 rounded-lg">{{ $order->note }}</p>
                </div>
                @endif
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-receipt mr-2 text-green-500"></i>Items Pesanan
                </h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex justify-between items-center border-b border-gray-200 pb-4">
                        <div class="flex items-center space-x-3">
                            @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" 
                                 class="w-12 h-12 object-cover rounded-lg">
                            @else
                            <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-box text-gray-400"></i>
                            </div>
                            @endif
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $item->product->name }}</h4>
                                <p class="text-sm text-gray-600">{{ ucfirst($item->product->type) }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                            <p class="text-sm font-medium text-gray-700">Subtotal: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <span class="text-lg font-bold text-gray-900">Total Amount</span>
                        <span class="text-lg font-bold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Status Update -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-sync-alt mr-2 text-purple-500"></i>Update Status
                </h3>
                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                    @csrf
                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 mb-4" required>
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Dibayar</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center space-x-2">
                        <i class="fas fa-save"></i>
                        <span>Update Status</span>
                    </button>
                </form>
            </div>

            <!-- Order Information -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-gray-500"></i>Informasi Pesanan
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Status Saat Ini:</span>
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
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Dibuat:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Diupdate:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $order->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            @if($order->file_path)
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-alt mr-2 text-blue-500"></i>File Dokumen
                </h3>
                <a href="{{ asset('storage/' . $order->file_path) }}" target="_blank" 
                   class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center space-x-2">
                    <i class="fas fa-eye"></i>
                    <span>Lihat Dokumen</span>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection