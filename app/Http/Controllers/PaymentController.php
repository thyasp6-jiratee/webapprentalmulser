<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function create(Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($rental->payment) {
            return redirect()->route('payments.show', $rental->payment)
                ->with('info', 'Anda sudah melakukan konfirmasi pembayaran');
        }

        $rentalWeeks = now()->diffInWeeks($rental->expiry_date);
        $totalPrice = $rental->game->price_per_week * $rentalWeeks;

        return view('payments.create', compact('rental', 'totalPrice'));
    }

    public function store(Request $request, Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($rental->payment) {
            return redirect()->route('payments.show', $rental->payment)
                ->with('info', 'Pembayaran sudah dikonfirmasi');
        }

        $request->validate([
            'payment_method' => 'required|in:bank_transfer,dana,ovo,gopay,shopeepay',
            'payment_proof' => 'required_if:payment_method,bank_transfer|image|mimes:jpg,jpeg,png|max:2048',
            'ewallet_phone' => 'required_if:payment_method,dana,ovo,gopay,shopeepay|string|min:10|max:15',
        ], [
            'payment_proof.required_if' => 'Bukti transfer wajib diupload untuk pembayaran bank transfer',
            'ewallet_phone.required_if' => 'Nomor HP E-Wallet wajib diisi',
            'ewallet_phone.min' => 'Nomor HP minimal 10 digit',
        ]);

        DB::beginTransaction();

        try {
            $rentalWeeks = now()->diffInWeeks($rental->expiry_date);
            $totalPrice = $rental->game->price_per_week * $rentalWeeks;

            $proofPath = null;
            if ($request->hasFile('payment_proof')) {
                $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
            }

            $payment = Payment::create([
                'user_id' => Auth::id(),
                'rental_id' => $rental->id,
                'amount' => $totalPrice,
                'payment_method' => $request->payment_method,
                'ewallet_phone' => $request->ewallet_phone,
                'status' => 'pending',
                'payment_proof' => $proofPath,
            ]);

            DB::commit();

            return redirect()->route('payments.show', $payment)
                ->with('success', 'Pembayaran berhasil dikonfirmasi. Menunggu verifikasi admin.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function show(Payment $payment)
    {
        if ($payment->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $rental = $payment->rental;
        $rental->load('game');

        return view('payments.show', compact('payment', 'rental'));
    }
}