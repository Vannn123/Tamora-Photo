@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Checkout</h1>
        <p class="text-blue-100">Lengkapi informasi pesanan Anda</p>
    </div>

    <form method="POST" action="{{ route('user.orders.store') }}" id="checkoutForm">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left Column - Order Details -->
            <div class="space-y-6">
                <!-- Delivery Type -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Metode Pengambilan</h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 transition duration-200">
                            <input type="radio" name="delivery_type" value="pickup" checked class="text-blue-600 focus:ring-blue-500">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-gray-900">Ambil di Toko</span>
                                    <span class="text-green-600 font-semibold">Gratis</span>
                                </div>
                                <p class="text-gray-600 text-sm mt-1">Ambil pesanan langsung di toko kami</p>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 transition duration-200">
                            <input type="radio" name="delivery_type" value="delivery" class="text-blue-600 focus:ring-blue-500">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-gray-900">Antar ke Tempat</span>
                                    <span class="text-orange-600 font-semibold">*Berbayar</span>
                                </div>
                                <p class="text-gray-600 text-sm mt-1">Pesanan diantar ke alamat Anda</p>
                            </div>
                        </label>
                    </div>

                    <!-- Delivery Address & Location (Conditional) -->
                    <div id="deliverySection" class="mt-4 hidden">
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Pengiriman</label>
                            <textarea name="delivery_address" id="deliveryAddress" rows="3" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                      placeholder="Masukkan alamat lengkap untuk pengiriman">{{ Auth::user()->address }}</textarea>
                        </div>
                        
                        <!-- Location Detection -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-semibold text-blue-800">Deteksi Lokasi & Jarak</h3>
                                    <p class="text-blue-600 text-sm mt-1">
                                        Aktifkan lokasi untuk menghitung ongkos kirim secara akurat
                                    </p>
                                    <div id="locationStatus" class="mt-2">
                                        <p class="text-sm text-gray-600">Lokasi belum terdeteksi</p>
                                    </div>
                                </div>
                                <button type="button" id="getLocationBtn" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-200">
                                    <i class="fas fa-map-marker-alt mr-1"></i> Deteksi Lokasi
                                </button>
                            </div>
                            
                            <!-- Loading Indicator -->
                            <div id="locationLoading" class="hidden mt-3">
                                <div class="flex items-center space-x-2 text-blue-600">
                                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                                    <span class="text-sm">Mendeteksi lokasi dan menghitung jarak...</span>
                                </div>
                            </div>
                            
                            <!-- Distance & Shipping Cost -->
                            <div id="shippingInfo" class="hidden mt-3 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Jarak dari toko:</span>
                                    <span id="distanceText" class="font-semibold"></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Biaya pengiriman:</span>
                                    <span id="shippingCostText" class="font-semibold"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Map Container (Optional) -->
                        <div id="mapContainer" class="mt-4 hidden">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="font-semibold text-gray-700">Peta Lokasi</h4>
                                <span class="text-xs text-gray-500">Powered by OpenStreetMap</span>
                            </div>
                            <div id="map" class="w-full h-64 rounded-lg border border-gray-300 bg-gray-100 flex items-center justify-center">
                                <p class="text-gray-500">Peta akan ditampilkan di sini</p>
                            </div>
                            <div id="mapMessage" class="mt-2 text-sm text-gray-600"></div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="distance" id="distanceInput">
                    <input type="hidden" name="shipping_cost" id="shippingCostInput">
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Metode Pembayaran</h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 transition duration-200">
                            <input type="radio" name="payment_method" value="qris" checked class="text-blue-600 focus:ring-blue-500">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-qrcode text-green-600"></i>
                                </div>
                                <div>
                                    <span class="font-semibold text-gray-900">QRIS</span>
                                    <p class="text-gray-600 text-sm">Semua e-wallet & mobile banking</p>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 transition duration-200">
                            <input type="radio" name="payment_method" value="cod" class="text-blue-600 focus:ring-blue-500">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-money-bill-wave text-orange-600"></i>
                                </div>
                                <div>
                                    <span class="font-semibold text-gray-900">Cash on Delivery (COD)</span>
                                    <p class="text-gray-600 text-sm">Bayar ketika pesanan diterima</p>
                                    <p class="text-xs text-orange-600 mt-1">*Minimal belanja Rp 10.000</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    
                    <!-- QRIS Code Display -->
                    <div id="qrisCode" class="mt-4 p-4 border border-green-200 rounded-lg bg-green-50 hidden">
                        <h3 class="font-semibold text-green-800 mb-2">Scan QRIS untuk Pembayaran</h3>
                        <div class="flex justify-center">
                            <!-- Ganti dengan path gambar QRIS Anda -->
                            <img src="{{ asset('images/qris.jpg') }}" alt="QRIS Code" class="w-48 h-48 border border-gray-300 rounded-lg">
                        </div>
                        <p class="text-center text-sm text-green-600 mt-2">
                            Scan kode QR di atas menggunakan aplikasi e-wallet atau mobile banking Anda
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="space-y-6">
                <!-- Order Items -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                        <div class="flex items-center space-x-3 border-b border-gray-200 pb-4">
                            @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" 
                                 class="w-16 h-16 object-cover rounded-lg">
                            @else
                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-{{ $item->product->type === 'jasa' ? 'print' : 'box' }} text-gray-400"></i>
                            </div>
                            @endif
                            
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $item->product->name }}</h3>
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
                            
                            <span class="font-semibold text-gray-900">
                                Rp {{ number_format($item->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pricing Breakdown -->
                    <div class="mt-6 space-y-2">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Pengiriman</span>
                            <span id="deliveryFee">Gratis</span>
                        </div>
                        <div class="border-t border-gray-200 pt-2">
                            <div class="flex justify-between text-lg font-semibold text-gray-900">
                                <span>Total</span>
                                <span id="grandTotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Customer</h2>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama</span>
                            <span class="font-semibold text-gray-900">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email</span>
                            <span class="font-semibold text-gray-900">{{ Auth::user()->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Telepon</span>
                            <span class="font-semibold text-gray-900">{{ Auth::user()->phone }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Alamat</span>
                            <span class="font-semibold text-gray-900 text-right">{{ Auth::user()->address }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <button type="submit" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-lg transition duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center space-x-2">
                        <i class="fas fa-credit-card"></i>
                        <span>Buat Pesanan</span>
                    </button>
                    
                    <a href="{{ route('user.cart.index') }}" 
                       class="w-full bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition duration-200 mt-3 flex items-center justify-center space-x-2">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Keranjang</span>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Load Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Konstanta toko (contoh lokasi toko)
    const STORE_LOCATION = {
        lat: 3.519325610640304, // Ganti dengan latitude toko Anda
        lng: 98.79243966976688 // Ganti dengan longitude toko Anda
    };
    
    // Delivery type toggle
    const deliveryTypeRadios = document.querySelectorAll('input[name="delivery_type"]');
    const deliverySection = document.getElementById('deliverySection');
    const deliveryFeeSpan = document.getElementById('deliveryFee');
    const grandTotalSpan = document.getElementById('grandTotal');
    const subtotal = {{ $total }};
    
    // Payment method elements
    const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
    const qrisCodeDiv = document.getElementById('qrisCode');
    const codRadio = document.querySelector('input[name="payment_method"][value="cod"]');
    
    // Location detection elements
    const getLocationBtn = document.getElementById('getLocationBtn');
    const locationStatus = document.getElementById('locationStatus');
    const locationLoading = document.getElementById('locationLoading');
    const shippingInfo = document.getElementById('shippingInfo');
    const distanceText = document.getElementById('distanceText');
    const shippingCostText = document.getElementById('shippingCostText');
    const distanceInput = document.getElementById('distanceInput');
    const shippingCostInput = document.getElementById('shippingCostInput');
    const mapContainer = document.getElementById('mapContainer');
    const mapElement = document.getElementById('map');
    const mapMessage = document.getElementById('mapMessage');
    
    // Variables
    let shippingCost = 0;
    let distance = 0;
    let map = null;
    let storeMarker = null;
    let userMarker = null;
    
    // Delivery type change handler
    deliveryTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'delivery') {
                deliverySection.classList.remove('hidden');
                updateTotal();
            } else {
                deliverySection.classList.add('hidden');
                shippingCost = 0;
                updateTotal();
            }
        });
    });
    
    // Payment method change handler
    paymentMethodRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'qris') {
                qrisCodeDiv.classList.remove('hidden');
            } else {
                qrisCodeDiv.classList.add('hidden');
            }
        });
    });
    
    // Initialize Leaflet Map
    function initMap(center) {
        if (!map) {
            map = L.map(mapElement).setView([center.lat, center.lng], 15);
            
            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 18
            }).addTo(map);
        }
        return map;
    }
    
    // Add marker to map
    function addMarker(map, position, title, color = 'red') {
        const icon = L.divIcon({
            html: `<div style="background-color: ${color}; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
            className: 'custom-marker',
            iconSize: [16, 16],
            iconAnchor: [8, 8]
        });
        
        return L.marker([position.lat, position.lng], { icon: icon })
            .addTo(map)
            .bindPopup(title);
    }
    
    // Calculate distance using OSRM (Open Source Routing Machine)
    async function calculateDrivingDistanceOSRM(origin, destination) {
        try {
            // OSRM API endpoint for route calculation
            const url = `https://router.project-osrm.org/route/v1/driving/${origin.lng},${origin.lat};${destination.lng},${destination.lat}?overview=false`;
            
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                const distanceInMeters = data.routes[0].distance;
                const distanceInKm = distanceInMeters / 1000;
                const durationInSeconds = data.routes[0].duration;
                const durationInMinutes = Math.round(durationInSeconds / 60);
                
                return {
                    distance: distanceInKm,
                    duration: durationInMinutes,
                    success: true
                };
            } else {
                throw new Error('Tidak dapat menghitung rute');
            }
        } catch (error) {
            console.error('OSRM Error:', error);
            // Fallback to Haversine formula if OSRM fails
            return calculateStraightDistance(origin, destination);
        }
    }
    
    // Calculate straight-line distance using Haversine formula (fallback)
    function calculateStraightDistance(origin, destination) {
        const R = 6371; // Radius of the earth in km
        const dLat = deg2rad(destination.lat - origin.lat);
        const dLon = deg2rad(destination.lng - origin.lng);
        const a = 
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(deg2rad(origin.lat)) * Math.cos(deg2rad(destination.lat)) * 
            Math.sin(dLon/2) * Math.sin(dLon/2); 
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)); 
        const distance = R * c; // Distance in km
        
        return {
            distance: distance,
            duration: Math.round((distance / 30) * 60), // Estimate duration (30 km/h average)
            success: false,
            isStraightLine: true
        };
    }
    
    function deg2rad(deg) {
        return deg * (Math.PI/180);
    }
    
    // Draw route on map (simplified line for OSM)
    function drawRoute(origin, destination) {
        if (!map) return;
        
        // Create a simple straight line for visualization
        const route = L.polyline([
            [origin.lat, origin.lng],
            [destination.lat, destination.lng]
        ], {
            color: 'blue',
            weight: 4,
            opacity: 0.7,
            dashArray: '10, 10'
        }).addTo(map);
        
        // Fit map to show both points
        const bounds = L.latLngBounds([
            [origin.lat, origin.lng],
            [destination.lat, destination.lng]
        ]);
        map.fitBounds(bounds, { padding: [20, 20] });
    }
    
    // Location detection
    getLocationBtn.addEventListener('click', async function() {
        if (!navigator.geolocation) {
            locationStatus.innerHTML = '<p class="text-red-600 text-sm">Browser tidak mendukung deteksi lokasi</p>';
            return;
        }
        
        locationLoading.classList.remove('hidden');
        locationStatus.innerHTML = '<p class="text-sm text-gray-600">Mendeteksi lokasi dan menghitung jarak...</p>';
        
        try {
            const position = await new Promise((resolve, reject) => {
                navigator.geolocation.getCurrentPosition(resolve, reject, {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 60000
                });
            });
            
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;
            const userLocation = { lat: userLat, lng: userLng };
            
            // Show map container
            mapContainer.classList.remove('hidden');
            
            // Initialize map centered between store and user
            const centerLat = (STORE_LOCATION.lat + userLat) / 2;
            const centerLng = (STORE_LOCATION.lng + userLng) / 2;
            initMap({ lat: centerLat, lng: centerLng });
            
            // Clear previous markers
            if (map) {
                map.eachLayer((layer) => {
                    if (layer instanceof L.Marker) {
                        map.removeLayer(layer);
                    }
                });
            }
            
            // Add markers
            storeMarker = addMarker(map, STORE_LOCATION, 'Lokasi Toko', 'red');
            userMarker = addMarker(map, userLocation, 'Lokasi Anda', 'blue');
            
            // Draw route
            drawRoute(STORE_LOCATION, userLocation);
            
            // Calculate distance using OSRM
            const distanceInfo = await calculateDrivingDistanceOSRM(STORE_LOCATION, userLocation);
            distance = distanceInfo.distance;
            
            // Calculate shipping cost
            if (distance <= 2) {
                shippingCost = 0;
            } else {
                shippingCost = (distance - 2) * 5000;
            }
            
            // Update UI
            locationLoading.classList.add('hidden');
            shippingInfo.classList.remove('hidden');
            
            const distanceType = distanceInfo.isStraightLine ? ' (Perkiraan Jarak Lurus)' : ' (Jarak Tempuh)';
            distanceText.textContent = distance.toFixed(2) + ' km' + distanceType;
            shippingCostText.textContent = shippingCost === 0 ? 'Gratis' : 'Rp ' + shippingCost.toLocaleString('id-ID');
            
            // Update map message
            mapMessage.innerHTML = `
                <p><strong>Jarak:</strong> ${distance.toFixed(2)} km</p>
                <p><strong>Perkiraan Waktu:</strong> ${distanceInfo.duration} menit</p>
                ${distanceInfo.isStraightLine ? '<p class="text-orange-600 text-xs">Menggunakan perkiraan jarak lurus</p>' : ''}
            `;
            
            // Update hidden inputs
            distanceInput.value = distance;
            shippingCostInput.value = shippingCost;
            
            // Update order summary
            updateTotal();
            
            // Update location status
            locationStatus.innerHTML = `
                <p class="text-green-600 text-sm">Lokasi berhasil terdeteksi dan jarak dihitung</p>
                <p class="text-xs text-gray-500">Lat: ${userLat.toFixed(4)}, Lng: ${userLng.toFixed(4)}</p>
            `;
            
        } catch (error) {
            locationLoading.classList.add('hidden');
            let errorMessage = 'Gagal mendapatkan lokasi: ';
            
            if (error.code) {
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage += 'Izin lokasi ditolak.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage += 'Informasi lokasi tidak tersedia.';
                        break;
                    case error.TIMEOUT:
                        errorMessage += 'Permintaan lokasi timeout.';
                        break;
                    default:
                        errorMessage += 'Error tidak diketahui.';
                        break;
                }
            } else {
                errorMessage += error.message;
            }
            
            locationStatus.innerHTML = `<p class="text-red-600 text-sm">${errorMessage}</p>`;
        }
    });
    
    // Function to update total price
    function updateTotal() {
        const deliveryType = document.querySelector('input[name="delivery_type"]:checked').value;
        
        if (deliveryType === 'pickup') {
            deliveryFeeSpan.textContent = 'Gratis';
            grandTotalSpan.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        } else {
            deliveryFeeSpan.textContent = shippingCost === 0 ? 'Gratis' : 'Rp ' + shippingCost.toLocaleString('id-ID');
            grandTotalSpan.textContent = 'Rp ' + (subtotal + shippingCost).toLocaleString('id-ID');
        }
    }
    
    // COD validation
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        if (codRadio.checked && subtotal < 10000) {
            e.preventDefault();
            alert('Minimal belanja untuk COD adalah Rp 10.000. Silakan pilih metode pembayaran lain atau tambah items ke keranjang.');
        }
    });
</script>

<style>
    .custom-marker {
        background: transparent !important;
        border: none !important;
    }
</style>
@endsection