<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'file_path',
        'note',
        'status',
        'total_amount',
        'cost_amount',
        'delivery_type',
        'delivery_address',
        'delivery_fee',
        'payment_method',
        'payment_status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getProfitAttribute()
    {
        return $this->total_amount - $this->cost_amount;
    }

    public function getGrandTotalAttribute()
    {
        return $this->total_amount + $this->delivery_fee;
    }
}