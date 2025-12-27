<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class UserProductController extends Controller
{
    public function services()
    {
        $services = Product::where('type', 'jasa')
            ->where('is_active', true)
            ->get();

        return view('user.products.services', compact('services'));
    }

    public function products()
    {
        $products = Product::where('type', 'barang')
            ->where('is_active', true)
            ->get();

        return view('user.products.products', compact('products'));
    }

    public function show(Product $product)
    {
        return view('user.products.show', compact('product'));
    }
}