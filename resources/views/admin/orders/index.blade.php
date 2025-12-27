@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Manajemen Pesanan</h1>
    <p class="text-gray-600 mt-2">Kelola semua pesanan dari customer</p>
</div>

<!-- Orders Table -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <h3 class="text-lg font-semibold text-gray-900">Daftar Pesanan</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Pesanan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Telepon</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $order->customer_phone }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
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
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $bgColor }}">
                            <i class="fas {{ $icon }} mr-1"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.orders.show', $order) }}" 
                           class="text-blue-600 hover:text-blue-900 transition duration-150 flex items-center space-x-1">
                            <i class="fas fa-eye"></i>
                            <span>Detail</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center">
                        <div class="text-gray-400 mb-2">
                            <i class="fas fa-shopping-cart text-4xl"></i>
                        </div>
                        <p class="text-gray-500">Belum ada pesanan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Status Legend -->
<div class="mt-6 bg-white rounded-2xl shadow-lg p-6">
    <h4 class="text-sm font-semibold text-gray-900 mb-4">Keterangan Status:</h4>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="flex items-center space-x-2">
            <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
            <span class="text-sm text-gray-600">Pending</span>
        </div>
        <div class="flex items-center space-x-2">
            <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
            <span class="text-sm text-gray-600">Dibayar</span>
        </div>
        <div class="flex items-center space-x-2">
            <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
            <span class="text-sm text-gray-600">Diproses</span>
        </div>
        <div class="flex items-center space-x-2">
            <span class="w-3 h-3 bg-green-500 rounded-full"></span>
            <span class="text-sm text-gray-600">Selesai</span>
        </div>
        <div class="flex items-center space-x-2">
            <span class="w-3 h-3 bg-red-500 rounded-full"></span>
            <span class="text-sm text-gray-600">Dibatalkan</span>
        </div>
    </div>
</div>
@endsection