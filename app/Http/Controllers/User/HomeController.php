<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Product::where('type', 'jasa')
            ->where('is_active', true)
            ->take(6)
            ->get();

        $products = Product::where('type', 'barang')
            ->where('is_active', true)
            ->take(6)
            ->get();

        return view('user.home', compact('services', 'products'));
    }
}