<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    // Menampilkan semua peminjaman yang pending (menunggu konfirmasi admin)
    public function pending()
    {
        $rentals = Rental::where('status', 'pending')
            ->with(['user', 'game', 'payment'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        return view('admin.rentals.pending', compact('rentals'));
    }

    // Menampilkan history semua peminjaman
    public function history()
    {
        $rentals = Rental::with(['user', 'game', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.rentals.history', compact('rentals'));
    }

    // Menampilkan semua pembayaran yang pending
    public function payments()
    {
        $payments = Payment::where('status', 'pending')
            ->with(['user', 'rental.game'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        return view('admin.rentals.payments', compact('payments'));
    }

    // Approve peminjaman (setelah pembayaran dikonfirmasi)
    public function approve(Rental $rental)
    {
        DB::beginTransaction();
        
        try {
            // Update rental status
            $rental->status = 'active';
            $rental->approved_at = now();
            $rental->save();
            
            DB::commit();
            
            return redirect()->back()->with('success', "Peminjaman game {$rental->game->name} oleh {$rental->user->name} berhasil disetujui!");
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menyetujui peminjaman: ' . $e->getMessage());
        }
    }

    // Approve pembayaran (konfirmasi bukti transfer)
    public function approvePayment(Payment $payment)
    {
        DB::beginTransaction();
        
        try {
            // Update payment status
            $payment->status = 'paid';
            $payment->paid_at = now();
            $payment->save();
            
            // Update rental status menjadi approved/active
            $rental = $payment->rental;
            $rental->status = 'active';
            $rental->approved_at = now();
            $rental->save();
            
            DB::commit();
            
            return redirect()->back()->with('success', "Pembayaran dari {$payment->user->name} berhasil dikonfirmasi!");
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal konfirmasi pembayaran: ' . $e->getMessage());
        }
    }

    // Reject peminjaman
    public function reject(Rental $rental)
    {
        DB::beginTransaction();
        
        try {
            // Kembalikan stock game
            $game = $rental->game;
            $game->stock += 1;
            $game->save();
            
            // Update rental status
            $rental->status = 'rejected';
            $rental->save();
            
            // Update payment status if exists
            if ($rental->payment) {
                $rental->payment->status = 'failed';
                $rental->payment->save();
            }
            
            DB::commit();
            
            return redirect()->back()->with('success', "Peminjaman game {$rental->game->name} oleh {$rental->user->name} ditolak.");
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menolak peminjaman: ' . $e->getMessage());
        }
    }

    // Reject payment
    public function rejectPayment(Payment $payment)
    {
        DB::beginTransaction();
        
        try {
            // Update payment status
            $payment->status = 'failed';
            $payment->save();
            
            // Update rental status
            $rental = $payment->rental;
            $rental->status = 'rejected';
            $rental->save();
            
            // Kembalikan stock game
            $game = $rental->game;
            $game->stock += 1;
            $game->save();
            
            DB::commit();
            
            return redirect()->back()->with('success', "Pembayaran dari {$payment->user->name} ditolak.");
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menolak pembayaran: ' . $e->getMessage());
        }
    }
}