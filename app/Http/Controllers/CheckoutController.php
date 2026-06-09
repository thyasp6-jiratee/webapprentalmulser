<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Rental;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function summary()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong!');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['weeks'];
        }
        
        return view('checkout.summary', compact('cart', 'total'));
    }
    
    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:bank_transfer,dana,ovo,gopay,shopeepay',
            'ewallet_phone' => 'required_if:payment_method,dana,ovo,gopay,shopeepay|nullable|string|min:10|max:15',
            'payment_proof' => 'required_if:payment_method,bank_transfer|nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kosong!');
        }
        
        DB::beginTransaction();
        
        try {
            $totalPrice = 0;
            $createdRentals = [];
            
            // Hitung total terlebih dahulu
            foreach ($cart as $item) {
                $game = Game::find($item['id']);
                
                if (!$game || $game->stock < 1) {
                    throw new \Exception("Game {$item['name']} sedang tidak tersedia");
                }
                
                $totalPrice += $item['price'] * $item['weeks'];
            }
            
            // Upload bukti transfer (jika bank transfer)
            $proofPath = null;
            if ($request->hasFile('payment_proof')) {
                $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
            }
            
            // Buat rental untuk setiap game di cart
            foreach ($cart as $item) {
                $game = Game::find($item['id']);
                
                // Kurangi stock
                $game->stock -= 1;
                $game->save();
                
                // PASTIKAN weeks adalah integer
                $weeks = (int) $item['weeks'];
                
                $rental = Rental::create([
                    'user_id' => Auth::id(),
                    'game_id' => $game->id,
                    'rental_date' => now(),
                    'expiry_date' => now()->addWeeks($weeks), // <-- PAKAI $weeks yang sudah integer
                    'status' => 'pending',
                ]);
                
                $createdRentals[] = $rental;
            }
            
            // Ambil rental pertama untuk dihubungkan ke payment
            $firstRental = $createdRentals[0];
            
            // Buat payment dengan rental_id yang sudah ada
            $payment = Payment::create([
                'user_id' => Auth::id(),
                'rental_id' => $firstRental->id,
                'amount' => $totalPrice,
                'payment_method' => $request->payment_method,
                'ewallet_phone' => $request->ewallet_phone,
                'status' => 'pending',
                'payment_proof' => $proofPath,
            ]);
            
            // Hapus session cart
            Session::forget('cart');
            
            DB::commit();
            
            Log::info('Checkout success', [
                'payment_id' => $payment->id, 
                'rental_ids' => collect($createdRentals)->pluck('id')
            ]);
            
            return redirect()->route('payments.show', $payment)
                ->with('success', "Pesanan berhasil dibuat! Total pembayaran: Rp " . number_format($totalPrice, 0, ',', '.'));
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Checkout error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memproses checkout: ' . $e->getMessage());
        }
    }
}