<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'file_path',
        'paper_size',
        'binding',
        'print_notes', // PASTIKAN INI ADA
        'page_count'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getTotalPriceAttribute()
    {
        $basePrice = $this->product->price;
        
        // Jika jasa print, hitung berdasarkan jumlah halaman
        if ($this->product->type === 'jasa' && $this->page_count > 1) {
            $basePrice = $this->product->price * $this->page_count;
        }
        
        // Jika binding, tambah biaya
        if ($this->binding) {
            $basePrice += 5000; // Biaya jilid
        }
        
        return $basePrice * $this->quantity;
    }
}