<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'game_id', 'rental_date', 'expiry_date', 'status', 'approved_at'
    ];

    protected $casts = [
        'rental_date' => 'datetime',
        'expiry_date' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function isExpired()
    {
        return now()->gt($this->expiry_date);
    }
}