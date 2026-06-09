<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::where('is_active', true);
        
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $games = $query->paginate(12);
        
        return view('games.index', compact('games'));
    }

    public function show(Game $game)
    {
        // Pastikan game aktif
        if (!$game->is_active) {
            abort(404, 'Game tidak ditemukan');
        }
        
        return view('games.show', compact('game'));
    }
}