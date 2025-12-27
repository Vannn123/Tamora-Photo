<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $orders = Order::with('items.product')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $order->load('items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $request->validate([
            'status' => 'required|in:pending,paid,processing,completed,cancelled'
        ]);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan berhasil diperbarui');
    }

    public function financeReport()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $completed_orders = Order::with('items.product')
            ->where('status', 'completed')
            ->latest()
            ->get();
        $total_revenue = $completed_orders->sum('total_amount');
        $total_cost = $completed_orders->sum('cost_amount');
        $total_profit = $total_revenue - $total_cost;
        $products_sold = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.name')
            ->get();
        return view('admin.finance.report', compact(
            'completed_orders',
            'total_revenue',
            'total_cost',
            'total_profit',
            'products_sold'
        ));
    }
}