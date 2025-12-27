<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Pesanan - {{ $order->order_number }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            margin: 0;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .section { 
            margin-bottom: 15px; 
        }
        .table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 10px 0;
        }
        .table th, .table td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total { 
            font-weight: bold; 
            font-size: 14px; 
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>STRUK PESANAN</h2>
        <h3>Print & Stationery Shop</h3>
        <p>No: {{ $order->order_number }}</p>
        <p>Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <h3>Informasi Pelanggan</h3>
        <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
        <p><strong>Telepon:</strong> {{ $order->customer_phone }}</p>
        @if($order->delivery_address)
        <p><strong>Alamat:</strong> {{ $order->delivery_address }}</p>
        @endif
    </div>

    <div class="section">
        <h3>Items Pesanan</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Produk/Layanan</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        {{ $item->product->name }}
                        @if($item->product->type === 'jasa')
                            @if($item->paper_size)
                            <br><small>Ukuran: {{ $item->paper_size }}</small>
                            @endif
                            @if($item->page_count)
                            <br><small>Halaman: {{ $item->page_count }}</small>
                            @endif
                            @if($item->binding)
                            <br><small>+ Jilid</small>
                            @endif
                        @endif
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Ringkasan Pembayaran</h3>
        <table style="width: 100%">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            @if($order->delivery_fee > 0)
            <tr>
                <td>Ongkos Kirim:</td>
                <td class="text-right">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="total">
                <td><strong>Total:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Informasi Pengiriman & Pembayaran</h3>
        <p><strong>Metode Pengiriman:</strong> 
            {{ $order->delivery_type === 'delivery' ? 'Diantar' : 'Ambil di Toko' }}
        </p>
        <p><strong>Metode Pembayaran:</strong> 
            {{ $order->payment_method === 'cod' ? 'COD' : ucfirst($order->payment_method) }}
        </p>
        <p><strong>Status Pembayaran:</strong> 
            <span style="color: {{ $order->payment_status === 'paid' ? 'green' : 'orange' }};">
                {{ $order->payment_status === 'paid' ? 'LUNAS' : 'MENUNGGU' }}
            </span>
        </p>
        <p><strong>Status Pesanan:</strong> {{ strtoupper($order->status) }}</p>
    </div>

    <div class="footer">
        <p><strong>Terima kasih atas pesanan Anda!</strong></p>
        <p>Silakan hubungi kami jika ada pertanyaan.</p>
    </div>
</body>
</html>