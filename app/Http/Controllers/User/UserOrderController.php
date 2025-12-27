<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with('items.product')
            ->latest()
            ->get();

        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');
        return view('user.orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        $cartItems = Auth::user()->carts()->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->withErrors('Keranjang belanja kosong.');
        }

        $total = $cartItems->sum(function($item) {
            return $item->total_price;
        });

        return view('user.orders.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'delivery_type' => 'required|in:pickup,delivery',
            'delivery_address' => 'required_if:delivery_type,delivery',
            'payment_method' => 'required|in:transfer,qris,cod'
        ]);

        $cartItems = Auth::user()->carts()->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->withErrors('Keranjang belanja kosong.');
        }

        $totalAmount = $cartItems->sum(function($item) {
            return $item->total_price;
        });

        $deliveryFee = 0;
        if ($request->delivery_type === 'delivery') {
            $distance = 7; // dalam km
            if ($distance > 5) {
                $deliveryFee = ($distance - 5) * 2000;
            }
        }
        if ($request->payment_method === 'cod' && $totalAmount < 10000) {
            return back()->withErrors('Minimal belanja untuk COD adalah Rp 10.000.');
        }

        $order = Order::create([
            'order_number' => 'ORD' . Str::upper(Str::random(8)),
            'user_id' => Auth::id(),
            'customer_name' => Auth::user()->name,
            'customer_phone' => Auth::user()->phone,
            'total_amount' => $totalAmount,
            'delivery_type' => $request->delivery_type,
            'delivery_address' => $request->delivery_address,
            'delivery_fee' => $deliveryFee,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'status' => 'pending'
        ]);

        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->price,
                'file_path' => $cartItem->file_path,
                'paper_size' => $cartItem->paper_size,
                'binding' => $cartItem->binding,
                'page_count' => $cartItem->page_count
            ]);
        }
        Auth::user()->carts()->delete();
        return redirect()->route('user.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function invoice(Order $order)
{
    if ($order->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    try {
        $pdf = \PDF::loadView('user.orders.invoice', compact('order'));
        return $pdf->download('struk-' . $order->order_number . '.pdf');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal menghasilkan struk: ' . $e->getMessage());
    }
    }
}