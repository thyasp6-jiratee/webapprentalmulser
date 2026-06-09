@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Konfirmasi Peminjaman</h1>
        <p class="text-gray-400 mt-2">Daftar peminjaman yang menunggu konfirmasi admin</p>
    </div>

    @if(isset($rentals) && $rentals->count() > 0)
        <div class="space-y-4">
            @foreach($rentals as $rental)
            <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
                <div class="flex flex-wrap justify-between items-start gap-4">
                    <!-- Info Kiri -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="text-xl font-bold text-white">{{ $rental->game->name }}</h3>
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-500/20 text-yellow-400">
                                ⏳ Menunggu Konfirmasi
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-400 text-sm">👤 Pembeli</p>
                                <p class="text-white font-semibold">{{ $rental->user->name }}</p>
                                <p class="text-gray-400 text-sm">{{ $rental->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">📅 Tanggal Sewa</p>
                                <p class="text-white">{{ $rental->rental_date->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">⏰ Berlaku Sampai</p>
                                <p class="text-white">{{ $rental->expiry_date->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">💰 Total Harga</p>
                                <p class="text-[#4a9eff] font-bold">
                                    Rp {{ number_format($rental->game->price_per_week * max(1, now()->diffInWeeks($rental->expiry_date)), 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Informasi Pembayaran -->
                        @if($rental->payment)
                        <div class="mt-4 p-3 bg-[#0a1928] rounded-lg">
                            <p class="text-gray-400 text-sm mb-2">💳 Informasi Pembayaran</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                                <div>
                                    <span class="text-gray-500">Metode:</span>
                                    <span class="text-white ml-2">
                                        @php
                                            $methods = [
                                                'bank_transfer' => '🏦 Bank Transfer',
                                                'dana' => '💙 Dana',
                                                'ovo' => '💜 OVO',
                                                'gopay' => '💚 GoPay',
                                                'shopeepay' => '🛒 ShopeePay',
                                            ];
                                        @endphp
                                        {{ $methods[$rental->payment->payment_method] ?? 'Unknown' }}
                                    </span>
                                </div>
                                @if($rental->payment->ewallet_phone)
                                <div>
                                    <span class="text-gray-500">No. E-Wallet:</span>
                                    <span class="text-white ml-2">{{ $rental->payment->ewallet_phone }}</span>
                                </div>
                                @endif
                                @if($rental->payment->payment_proof)
                                <div class="col-span-2">
                                    <a href="{{ Storage::url($rental->payment->payment_proof) }}" target="_blank" 
                                       class="text-[#4a9eff] hover:underline">
                                        📷 Lihat Bukti Transfer
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex gap-2 min-w-[200px]">
                        <form action="{{ route('admin.rentals.approve', $rental) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg text-white font-semibold transition">
                                ✅ Setujui
                            </button>
                        </form>
                        <form action="{{ route('admin.rentals.reject', $rental) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-white font-semibold transition" 
                                    onclick="return confirm('Yakin ingin menolak peminjaman ini?')">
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
            <h3 class="text-xl font-bold text-white mb-2">Tidak Ada Peminjaman Pending</h3>
            <p class="text-gray-400">Semua peminjaman sudah dikonfirmasi</p>
        </div>
    @endif
</div>
@endsection