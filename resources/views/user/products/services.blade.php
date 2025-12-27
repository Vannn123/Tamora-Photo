@extends('layouts.user')

@section('title', 'Jasa Print')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Jasa Printing</h1>
    <p class="text-blue-100">Pilih jasa printing yang Anda butuhkan</p>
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
            <p class="text-gray-600 mb-4">{{ $service->description }}</p>
            
            <div class="mb-4">
                <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                <span class="text-gray-500 text-sm">/lembar</span>
            </div>

            @auth
            <button onclick="openPrintModal({{ $service }})" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                <i class="fas fa-cart-plus mr-2"></i>Pesan Sekarang
            </button>
            @else
            <a href="{{ route('user.login') }}" 
               class="w-full bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200 block text-center">
                <i class="fas fa-sign-in-alt mr-2"></i>Login untuk Memesan
            </a>
            @endauth
        </div>
    </div>
    @endforeach
</div>

<!-- Print Modal -->
<div id="printModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Pesan Jasa Print</h3>
                <button onclick="closePrintModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="printForm" method="POST" action="{{ route('user.cart.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="product_id" id="modal_product_id">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Upload File</label>
                        <input type="file" name="file" 
                               class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                        <p class="text-xs text-gray-500 mt-1">Format: PDF, DOC, DOCX, JPG, PNG (Max: 5MB)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Kertas</label>
                        <select name="paper_size" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                            <option value="A4">A4 - Rp <span id="priceA4">0</span>/lembar</option>
                            <option value="A3">A3 - Rp <span id="priceA3">0</span>/lembar</option>
                            <option value="A2">A2 - Rp <span id="priceA2">0</span>/lembar</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Halaman</label>
                        <input type="number" name="page_count" value="1" min="1" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="binding" value="1" 
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label class="ml-2 text-sm text-gray-700">
                            Jilid dokumen (+ Rp 5.000)
                        </label>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Khusus</label>
                        <textarea name="print_notes" rows="2" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                  placeholder="Contoh: print hitam putih, margin tertentu, dll..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kuantitas</label>
                        <input type="number" name="quantity" value="1" min="1" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                    </div>

                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-sm text-blue-800">
                            <i class="fas fa-info-circle mr-2"></i>
                            Harga akan dihitung berdasarkan jumlah halaman dan ukuran kertas
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex space-x-4">
                    <button type="submit" 
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200">
                        <i class="fas fa-cart-plus mr-2"></i>Tambah ke Keranjang
                    </button>
                    <button type="button" onclick="closePrintModal()" 
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openPrintModal(service) {
        document.getElementById('modal_product_id').value = service.id;
        
        // Set harga berdasarkan ukuran kertas (contoh: A3 2x harga A4, A2 3x harga A4)
        const basePrice = service.price;
        document.getElementById('priceA4').textContent = basePrice.toLocaleString('id-ID');
        document.getElementById('priceA3').textContent = (basePrice * 2).toLocaleString('id-ID');
        document.getElementById('priceA2').textContent = (basePrice * 3).toLocaleString('id-ID');
        
        document.getElementById('printModal').classList.remove('hidden');
    }

    function closePrintModal() {
        document.getElementById('printModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('printModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closePrintModal();
        }
    });
</script>
@endsection