@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Status Pembayaran</h1>
        <p class="text-gray-400 mt-2">Informasi status pembayaran peminjaman Anda</p>
    </div>

    <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
        <!-- Status Card -->
        <div class="text-center mb-6">
            @if($payment->status == 'pending')
                <div class="inline-flex items-center gap-2 bg-yellow-500/20 border border-yellow-500 rounded-full px-4 py-2">
                    <span class="text-yellow-400">⏳</span>
                    <span class="text-yellow-400 font-semibold">Menunggu Konfirmasi Admin</span>
                </div>
            @elseif($payment->status == 'paid')
                <div class="inline-flex items-center gap-2 bg-green-500/20 border border-green-500 rounded-full px-4 py-2">
                    <span class="text-green-400">✅</span>
                    <span class="text-green-400 font-semibold">Pembayaran Dikonfirmasi</span>
                </div>
            @else
                <div class="inline-flex items-center gap-2 bg-red-500/20 border border-red-500 rounded-full px-4 py-2">
                    <span class="text-red-400">❌</span>
                    <span class="text-red-400 font-semibold">Pembayaran Gagal</span>
                </div>
            @endif
        </div>

        <!-- Detail Payment -->
        <div class="space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                <span class="text-gray-400">ID Transaksi</span>
                <span class="text-white font-bold">#{{ $payment->id }}</span>
            </div>
            <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                <span class="text-gray-400">Game</span>
                <span class="text-white font-bold">{{ $rental->game->name }}</span>
            </div>
            <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                <span class="text-gray-400">Metode Pembayaran</span>
                <span class="text-white font-bold">
                    {{ $payment->payment_method_icon }} {{ $payment->payment_method_name }}
                </span>
            </div>
            @if($payment->ewallet_phone)
            <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                <span class="text-gray-400">Nomor E-Wallet</span>
                <span class="text-white font-bold">{{ $payment->ewallet_phone }}</span>
            </div>
            @endif
            <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                <span class="text-gray-400">Jumlah Dibayar</span>
                <span class="text-[#4a9eff] font-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                <span class="text-gray-400">Tanggal Pembayaran</span>
                <span class="text-white">{{ $payment->created_at->format('d/m/Y H:i') }}</span>
            </div>
            @if($payment->paid_at)
            <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                <span class="text-gray-400">Dikonfirmasi Pada</span>
                <span class="text-white">{{ $payment->paid_at->format('d/m/Y H:i') }}</span>
            </div>
            @endif
        </div>

        <!-- Bukti Transfer (hanya untuk bank transfer) -->
        @if($payment->payment_proof)
        <div class="mt-6">
            <h3 class="text-white font-bold mb-2">Bukti Transfer</h3>
            <a href="{{ Storage::url($payment->payment_proof) }}" target="_blank" 
               class="inline-block bg-[#1e3a5f] hover:bg-[#2c5a8c] px-4 py-2 rounded-lg text-white transition">
                📷 Lihat Bukti Transfer
            </a>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="mt-8 flex gap-3">
            <a href="{{ route('rentals.my-rentals') }}" class="flex-1 bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-3 rounded-lg text-white transition font-semibold">
                Lihat Peminjaman Saya
            </a>
            @if($payment->status == 'paid')
            <a href="{{ route('games.index') }}" class="flex-1 btn-primary text-center px-4 py-3 rounded-lg text-white font-semibold">
                🎮 Cari Game Lain
            </a>
            @endif
        </div>
    </div>
</div>

<style>
    .btn-primary {
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5a8c 100%);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2c5a8c 0%, #3a6ea5 100%);
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0, 150, 255, 0.3);
    }
</style>
@endsection