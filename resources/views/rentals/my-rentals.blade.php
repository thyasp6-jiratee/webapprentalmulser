@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Riwayat Peminjaman Saya</h1>
        <p class="text-gray-400 mt-2">Daftar semua game yang pernah Anda sewa</p>
    </div>

    @if($rentals->count() > 0)
        <div class="space-y-4">
            @foreach($rentals as $rental)
            <div class="bg-[#0d2840] rounded-lg border border-[#1e3a5f] overflow-hidden card-glow">
                <div class="p-6">
                    <div class="flex flex-wrap justify-between items-start gap-4">
                        <!-- Game Info -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-bold text-white">{{ $rental->game->name }}</h3>
                                <span class="px-2 py-1 text-xs rounded-full 
                                    @if($rental->status == 'active') bg-green-500 text-white
                                    @elseif($rental->status == 'pending') bg-yellow-500 text-white
                                    @elseif($rental->status == 'approved') bg-blue-500 text-white
                                    @elseif($rental->status == 'expired') bg-gray-500 text-white
                                    @elseif($rental->status == 'rejected') bg-red-500 text-white
                                    @else bg-gray-500 text-white @endif">
                                    @if($rental->status == 'active') ✅ Aktif
                                    @elseif($rental->status == 'pending') ⏳ Menunggu Konfirmasi
                                    @elseif($rental->status == 'approved') 👍 Disetujui
                                    @elseif($rental->status == 'expired') ⏰ Kadaluarsa
                                    @elseif($rental->status == 'rejected') ❌ Ditolak
                                    @else {{ ucfirst($rental->status) }} @endif
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                                <div>
                                    <p class="text-gray-400 text-sm">📅 Tanggal Sewa</p>
                                    <p class="text-white">{{ $rental->rental_date->format('d/m/Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">⏰ Berlaku Sampai</p>
                                    <p class="text-white {{ $rental->isExpired() ? 'text-red-400' : '' }}">
                                        {{ $rental->expiry_date->format('d/m/Y H:i') }}
                                        @if($rental->isExpired() && $rental->status == 'active')
                                            <span class="text-red-400 text-sm ml-2">(Kadaluarsa)</span>
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">💰 Harga/Minggu</p>
                                    <p class="text-[#4a9eff] font-bold">Rp {{ number_format($rental->game->price_per_week, 0, ',', '.') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">🆔 ID Transaksi</p>
                                    <p class="text-white text-sm">#{{ $rental->id }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col gap-2 min-w-[150px]">
                            @if($rental->status == 'approved' || $rental->status == 'active')
                                @if(!$rental->isExpired())
                                    <a href="{{ $rental->game->download_link }}" target="_blank" 
                                       class="bg-gradient-to-r from-green-600 to-green-800 hover:from-green-700 hover:to-green-900 text-center px-4 py-2 rounded-lg text-white text-sm transition btn-glow">
                                        ⬇️ Download Game
                                    </a>
                                    <a href="{{ $rental->game->itchio_link }}" target="_blank" 
                                       class="bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-2 rounded-lg text-white text-sm transition">
                                        🎮 Itch.io
                                    </a>
                                    <a href="{{ $rental->game->github_link }}" target="_blank" 
                                       class="bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-2 rounded-lg text-white text-sm transition">
                                        🐙 GitHub
                                    </a>
                                @else
                                    <button disabled class="bg-gray-600 cursor-not-allowed px-4 py-2 rounded-lg text-white text-sm">
                                        ⏰ Masa Aktif Habis
                                    </button>
                                @endif
                            @elseif($rental->status == 'pending')
                                <button disabled class="bg-yellow-600 cursor-not-allowed px-4 py-2 rounded-lg text-white text-sm">
                                    ⏳ Menunggu Konfirmasi Admin
                                </button>
                                <p class="text-yellow-400 text-xs text-center mt-1">
                                    Silakan tunggu admin mengkonfirmasi peminjaman Anda
                                </p>
                            @elseif($rental->status == 'rejected')
                                <button disabled class="bg-red-600 cursor-not-allowed px-4 py-2 rounded-lg text-white text-sm">
                                    ❌ Peminjaman Ditolak
                                </button>
                                <p class="text-red-400 text-xs text-center mt-1">
                                    Hubungi admin untuk informasi lebih lanjut
                                </p>
                            @elseif($rental->status == 'expired')
                                <button disabled class="bg-gray-600 cursor-not-allowed px-4 py-2 rounded-lg text-white text-sm">
                                    ⏰ Kadaluarsa
                                </button>
                                <a href="{{ route('games.show', $rental->game) }}" class="mt-2 bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-2 rounded-lg text-white text-sm transition">
                                    🔄 Sewa Lagi
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Payment Info if exists -->
                    @if($rental->payment)
                    <div class="mt-4 pt-4 border-t border-[#1e3a5f]">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-400 text-sm">💳 Status Pembayaran</p>
                                <span class="text-sm {{ $rental->payment->status == 'paid' ? 'text-green-400' : 'text-yellow-400' }}">
                                    {{ $rental->payment->status == 'paid' ? 'Sudah Dibayar' : 'Menunggu Pembayaran' }}
                                </span>
                            </div>
                            @if($rental->payment->paid_at)
                            <div>
                                <p class="text-gray-400 text-sm">📅 Dibayar Pada</p>
                                <p class="text-white text-sm">{{ $rental->payment->paid_at->format('d/m/Y H:i') }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-gray-400 text-sm">💰 Total Dibayar</p>
                                <p class="text-[#4a9eff] font-bold">Rp {{ number_format($rental->payment->amount, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="bg-[#0d2840] rounded-lg p-12 text-center border border-[#1e3a5f]">
            <div class="text-6xl mb-4">🎮</div>
            <h3 class="text-xl font-bold text-white mb-2">Belum Ada Peminjaman</h3>
            <p class="text-gray-400 mb-6">Anda belum menyewa game apapun</p>
            <a href="{{ route('games.index') }}" class="btn-primary inline-block px-6 py-2 rounded-lg text-white">
                Lihat Game Sekarang
            </a>
        </div>
    @endif
</div>

<style>
    .btn-glow {
        transition: all 0.3s ease;
    }
    .btn-glow:hover {
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0, 150, 255, 0.3);
    }
</style>
@endsection