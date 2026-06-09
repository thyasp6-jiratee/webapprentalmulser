@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Konfirmasi Pembayaran</h1>
        <p class="text-gray-400 mt-2">Daftar pembayaran yang menunggu verifikasi</p>
    </div>

    @if($payments->count() > 0)
        <div class="space-y-4">
            @foreach($payments as $payment)
            <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
                <div class="flex flex-wrap justify-between items-start gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="text-xl font-bold text-white">{{ $payment->rental->game->name }}</h3>
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-500/20 text-yellow-400">
                                ⏳ Menunggu Verifikasi
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-400 text-sm">👤 Pembeli</p>
                                <p class="text-white font-semibold">{{ $payment->user->name }}</p>
                                <p class="text-gray-400 text-sm">{{ $payment->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">💰 Jumlah Dibayar</p>
                                <p class="text-[#4a9eff] font-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">💳 Metode Pembayaran</p>
                                <p class="text-white">{{ $payment->payment_method_icon }} {{ $payment->payment_method_name }}</p>
                            </div>
                            @if($payment->ewallet_phone)
                            <div>
                                <p class="text-gray-400 text-sm">📱 No. E-Wallet</p>
                                <p class="text-white">{{ $payment->ewallet_phone }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-gray-400 text-sm">📅 Tanggal</p>
                                <p class="text-white">{{ $payment->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        @if($payment->payment_proof)
                        <div class="mt-4">
                            <a href="{{ Storage::url($payment->payment_proof) }}" target="_blank" 
                               class="inline-flex items-center gap-2 bg-[#1e3a5f] hover:bg-[#2c5a8c] px-4 py-2 rounded-lg text-white transition">
                                📷 Lihat Bukti Transfer
                            </a>
                        </div>
                        @endif
                    </div>

                    <div class="flex gap-2 min-w-[200px]">
                        <form action="{{ route('admin.rentals.approve-payment', $payment) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg text-white font-semibold transition">
                                ✅ Konfirmasi
                            </button>
                        </form>
                        <form action="{{ route('admin.rentals.reject-payment', $payment) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-white font-semibold transition"
                                    onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                                ❌ Tolak
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="bg-[#0d2840] rounded-xl p-12 text-center border border-[#1e3a5f]">
            <div class="text-6xl mb-4">✅</div>
            <h3 class="text-xl font-bold text-white mb-2">Tidak Ada Pembayaran Pending</h3>
            <p class="text-gray-400">Semua pembayaran sudah diverifikasi</p>
        </div>
    @endif
</div>
@endsection