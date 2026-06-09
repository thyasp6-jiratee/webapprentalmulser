<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // Menampilkan halaman cart
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['weeks'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }
    
    // Menambahkan game ke cart
    public function add(Request $request, Game $game)
    {
        $request->validate([
            'weeks' => 'required|integer|min:1|max:4'
        ]);
        
        $cart = Session::get('cart', []);
        
        // Cek apakah game sudah ada di cart
        if (isset($cart[$game->id])) {
            // Update durasi jika sudah ada
            $cart[$game->id]['weeks'] = $request->weeks;
            $message = "Durasi sewa {$game->name} berhasil diupdate!";
        } else {
            // Tambah game baru ke cart
            $cart[$game->id] = [
                'id' => $game->id,
                'name' => $game->name,
                'price' => $game->price_per_week,
                'weeks' => $request->weeks,
                'cover_image' => $game->cover_image,
                'stock' => $game->stock
            ];
            $message = "{$game->name} berhasil ditambahkan ke keranjang!";
        }
        
        Session::put('cart', $cart);
        
        return redirect()->route('cart.index')
            ->with('success', $message);
    }
    
    // Mengupdate durasi sewa di cart
    public function update(Request $request, $gameId)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$gameId])) {
            $cart[$gameId]['weeks'] = $request->weeks;
            Session::put('cart', $cart);
            
            return redirect()->route('cart.index')
                ->with('success', 'Durasi sewa berhasil diupdate');
        }
        
        return redirect()->route('cart.index')
            ->with('error', 'Game tidak ditemukan di keranjang');
    }
    
    // Menghapus game dari cart
    public function remove($gameId)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$gameId])) {
            $gameName = $cart[$gameId]['name'];
            unset($cart[$gameId]);
            Session::put('cart', $cart);
            
            return redirect()->route('cart.index')
                ->with('success', "{$gameName} dihapus dari keranjang");
        }
        
        return redirect()->route('cart.index')
            ->with('error', 'Game tidak ditemukan di keranjang');
    }
}