@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Laporan Keuangan</h1>
    <p class="text-gray-600 mt-2">Rekap keuangan dan analisis penjualan</p>
</div>

<!-- Financial Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition duration-300">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-600">Total Pendapatan</h3>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($total_revenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Total Cost -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition duration-300">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <i class="fas fa-receipt text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-600">Total Modal</h3>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($total_cost, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Total Profit -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition duration-300">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <i class="fas fa-chart-line text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-gray-600">Total Keuntungan</h3>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($total_profit, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Products Sold -->
    <div class="bg-white rounded-2xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar mr-2 text-blue-500"></i>Barang Terjual
            </h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @forelse($products_sold as $product)
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-box text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $product->name }}</h4>
                            <p class="text-sm text-gray-600">Terjual</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-bold text-blue-600">{{ $product->total_sold }}</span>
                        <p class="text-sm text-gray-600">pcs</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <i class="fas fa-chart-bar text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Belum ada data penjualan</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Completed Orders -->
    <div class="bg-white rounded-2xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list-alt mr-2 text-green-500"></i>Pesanan Selesai
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Keuntungan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($completed_orders as $order)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            {{ $order->order_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                            +Rp {{ number_format($order->profit, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->created_at->format('d/m/Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center">
                            <div class="text-gray-400 mb-2">
                                <i class="fas fa-receipt text-4xl"></i>
                            </div>
                            <p class="text-gray-500">Belum ada pesanan selesai</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Profit Margin -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-percentage mr-2 text-purple-500"></i>Margin Keuntungan
        </h3>
        <div class="text-center">
            @php
                $margin = $total_revenue > 0 ? ($total_profit / $total_revenue) * 100 : 0;
            @endphp
            <div class="text-4xl font-bold text-purple-600 mb-2">{{ number_format($margin, 1) }}%</div>
            <p class="text-gray-600">Margin keuntungan dari total pendapatan</p>
        </div>
    </div>

    <!-- Average Order Value -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-calculator mr-2 text-blue-500"></i>Rata-rata Pesanan
        </h3>
        <div class="text-center">
            @php
                $avgOrder = $completed_orders->count() > 0 ? $total_revenue / $completed_orders->count() : 0;
            @endphp
            <div class="text-4xl font-bold text-blue-600 mb-2">Rp {{ number_format($avgOrder, 0, ',', '.') }}</div>
            <p class="text-gray-600">Rata-rata nilai per pesanan</p>
        </div>
    </div>
</div>
@endsection