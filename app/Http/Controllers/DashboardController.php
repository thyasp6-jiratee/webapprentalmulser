<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            // Admin dashboard
            $totalGames = Game::count();
            $activeRentals = Rental::where('status', 'active')->count();
            $pendingRentals = Rental::where('status', 'pending')->count();
            $totalRevenue = Rental::where('status', 'active')
                ->with('game')
                ->get()
                ->sum(function($rental) {
                    return $rental->game->price_per_week;
                });
            
            return view('dashboard.admin', compact('totalGames', 'activeRentals', 'pendingRentals', 'totalRevenue'));
        } else {
            // Customer dashboard
            $myRentals = Rental::where('user_id', Auth::id())
                ->with('game')
                ->latest()
                ->take(5)
                ->get();
            
            $availableGames = Game::where('is_active', true)
                ->where('stock', '>', 0)
                ->take(6)
                ->get();
            
            return view('dashboard.customer', compact('myRentals', 'availableGames'));
        }
    }
}