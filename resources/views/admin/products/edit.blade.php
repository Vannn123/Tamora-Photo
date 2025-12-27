@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Produk/Jasa</h1>
        <p class="text-gray-600 mt-2">Edit informasi produk atau jasa</p>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2 text-blue-500"></i>Nama Produk/Jasa
                    </label>
                    <input type="text" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" 
                           value="{{ old('name', $product->name) }}" required placeholder="Contoh: Fotocopy A4">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-list mr-2 text-blue-500"></i>Tipe
                    </label>
                    <select name="type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                        <option value="jasa" {{ old('type', $product->type) == 'jasa' ? 'selected' : '' }}>Jasa</option>
                        <option value="barang" {{ old('type', $product->type) == 'barang' ? 'selected' : '' }}>Barang</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave mr-2 text-blue-500"></i>Harga (Rp)
                    </label>
                    <input type="number" name="price" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" 
                           value="{{ old('price', $product->price) }}" min="0" step="0.01" required placeholder="0">
                </div>

                <div id="stock-field" style="{{ $product->type == 'barang' ? '' : 'display: none;' }}">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-boxes mr-2 text-blue-500"></i>Stok
                    </label>
                    <input type="number" name="stock" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" 
                           value="{{ old('stock', $product->stock) }}" min="0" placeholder="0">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left mr-2 text-blue-500"></i>Deskripsi
                </label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" 
                          placeholder="Deskripsi produk atau jasa...">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-image mr-2 text-blue-500"></i>Gambar
                </label>
                
                @if($product->image)
                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                         class="w-32 h-32 object-cover rounded-lg shadow-md border">
                </div>
                @endif
                
                <input type="file" name="image" accept="image/*" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                <p class="text-sm text-gray-500 mt-2">Format: JPEG, PNG, JPG, GIF (Maksimal 2MB)</p>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" 
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" 
                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">Aktif</label>
            </div>

            <div class="flex space-x-4 pt-6 border-t">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 transform hover:scale-105 shadow-lg flex items-center space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Update Produk</span>
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition duration-200 flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.querySelector('select[name="type"]');
        const stockField = document.getElementById('stock-field');

        function toggleStockField() {
            if (typeSelect.value === 'barang') {
                stockField.style.display = 'block';
            } else {
                stockField.style.display = 'none';
            }
        }

        typeSelect.addEventListener('change', toggleStockField);
    });
</script>
@endsection