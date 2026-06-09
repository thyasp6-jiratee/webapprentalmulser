<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil beberapa game terbaru untuk ditampilkan di landing page
        $featuredGames = Game::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();
        
        return view('landing', compact('featuredGames'));
    }
}