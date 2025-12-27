<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserCartController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()->carts()->with('product')->get();
        $total = $cartItems->sum(function($item) {
            return $item->total_price;
        });

        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'paper_size' => 'nullable|in:A2,A3,A4',
            'binding' => 'nullable|boolean',
            'print_notes' => 'nullable|string|max:500',
            'page_count' => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        $cartData = [
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'binding' => $request->boolean('binding', false), // Use boolean method for safety
            'print_notes' => $request->print_notes ?? null, // Ensure it's null if empty
            'page_count' => $request->page_count ?? 1
        ];

        // Jika produk adalah jasa print
        if ($product->type === 'jasa' && $request->has('paper_size')) {
            $cartData['paper_size'] = $request->paper_size;
            
            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('prints', 'public');
                $cartData['file_path'] = $filePath;
            }
        }

        // Cek apakah item sudah ada di cart
        $existingCart = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('paper_size', $cartData['paper_size'] ?? null)
            ->where('binding', $cartData['binding'])
            ->first();

        if ($existingCart) {
            $existingCart->update([
                'quantity' => $existingCart->quantity + $request->quantity,
                'print_notes' => $request->print_notes ?? $existingCart->print_notes,
                'page_count' => $request->page_count ?? $existingCart->page_count
            ]);
            
            return redirect()->route('user.cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        } else {
            Cart::create($cartData);
            return redirect()->route('user.cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        }
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart->update(['quantity' => $request->quantity]);

        return redirect()->route('user.cart.index')->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function destroy(Cart $cart)
    {
        // Hapus file jika ada
        if ($cart->file_path) {
            Storage::disk('public')->delete($cart->file_path);
        }
        
        $cart->delete();
        return redirect()->route('user.cart.index')->with('success', 'Item berhasil dihapus dari keranjang!');
    }
}