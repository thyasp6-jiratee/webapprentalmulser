<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price_per_week', 'cover_image',
        'download_link', 'itchio_link', 'github_link', 'stock', 'is_active'
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function isAvailable()
    {
        return $this->stock > 0 && $this->is_active;
    }
}