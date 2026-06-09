<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function rent(Game $game)
    {
        if (!$game->isAvailable()) {
            return back()->with('error', 'Game tidak tersedia');
        }

        $existingRental = Rental::where('user_id', Auth::id())
            ->where('game_id', $game->id)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->first();

        if ($existingRental) {
            return back()->with('error', 'Anda sudah menyewa game ini');
        }

        return view('rentals.checkout', compact('game'));
    }

    public function store(Request $request, Game $game)
    {
        $request->validate([
            'rental_weeks' => 'required|integer|min:1|max:4',
        ]);

        if (!$game->isAvailable()) {
            return back()->with('error', 'Game tidak tersedia');
        }

        DB::beginTransaction();

        try {
            // Kurangi stock
            $game->stock -= 1;
            $game->save();

            // Pastikan rental_weeks adalah integer
            $rentalWeeks = (int) $request->rental_weeks;
            
            // Hitung expiry date
            $expiryDate = now()->addWeeks($rentalWeeks);
            
            // Hitung total harga
            $totalPrice = $game->price_per_week * $rentalWeeks;

            $rental = Rental::create([
                'user_id' => Auth::id(),
                'game_id' => $game->id,
                'rental_date' => now(),
                'expiry_date' => $expiryDate,
                'status' => 'pending',
            ]);

            DB::commit();

            // Redirect ke halaman pembayaran dengan data rental
            return redirect()->route('payments.create', $rental)
                ->with('success', 'Silakan lakukan pembayaran sebesar Rp ' . number_format($totalPrice, 0, ',', '.'));

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal melakukan peminjaman: ' . $e->getMessage());
        }
    }

    public function myRentals()
    {
        $rentals = Rental::where('user_id', Auth::id())
            ->with('game', 'payment')
            ->orderBy('created_at', 'desc')
            ->get();

        // Check for expired rentals
        foreach ($rentals as $rental) {
            if ($rental->status === 'active' && $rental->isExpired()) {
                $rental->status = 'expired';
                $rental->save();
                
                // Increase stock back
                $game = $rental->game;
                $game->stock += 1;
                $game->save();
            }
        }

        return view('rentals.my-rentals', compact('rentals'));
    }
}