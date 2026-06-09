<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'rental_id', 
        'amount', 
        'payment_method', 
        'ewallet_phone', 
        'status', 
        'payment_proof', 
        'paid_at'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function getPaymentMethodNameAttribute()
    {
        $methods = [
            'bank_transfer' => '🏦 Bank Transfer',
            'dana' => '💙 Dana',
            'ovo' => '💜 OVO',
            'gopay' => '💚 GoPay',
            'shopeepay' => '🛒 ShopeePay',
        ];
        return $methods[$this->payment_method] ?? 'Unknown';
    }

    public function getPaymentMethodIconAttribute()
    {
        $icons = [
            'bank_transfer' => '🏦',
            'dana' => '💙',
            'ovo' => '💜',
            'gopay' => '💚',
            'shopeepay' => '🛒',
        ];
        return $icons[$this->payment_method] ?? '💰';
    }
}