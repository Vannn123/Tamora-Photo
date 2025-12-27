<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_products' => Product::count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount') ?? 0,
            'total_profit' => (Order::where('status', 'completed')->sum('total_amount') ?? 0) - (Order::where('status', 'completed')->sum('cost_amount') ?? 0)
        ];

        $recent_orders = Order::with('items.product')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_orders'));
    }
}