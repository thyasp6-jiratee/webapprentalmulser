@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Checkout Peminjaman</h1>
        <p class="text-gray-400 mt-2">Konfirmasi detail peminjaman game Anda</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Game Info -->
        <div class="bg-[#0d2840] rounded-lg border border-[#1e3a5f] p-6">
            <h2 class="text-xl font-bold text-white mb-4">Detail Game</h2>
            
            @if($game->cover_image)
                <img src="{{ Storage::url($game->cover_image) }}" alt="{{ $game->name }}" class="w-full h-48 object-cover rounded-lg mb-4">
            @else
                <div class="w-full h-48 bg-gradient-to-br from-[#1e3a5f] to-[#0a1928] rounded-lg flex items-center justify-center mb-4">
                    <span class="text-6xl">🎮</span>
                </div>
            @endif
            
            <h3 class="text-2xl font-bold text-white mb-2">{{ $game->name }}</h3>
            <p class="text-gray-400 text-sm mb-4">{{ $game->description }}</p>
            
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-400">Harga per Minggu</span>
                    <span class="text-[#4a9eff] font-bold">Rp {{ number_format($game->price_per_week, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Stock Tersedia</span>
                    <span class="text-white">{{ $game->stock }} unit</span>
                </div>
            </div>
        </div>

        <!-- Rental Form -->
        <div class="bg-[#0d2840] rounded-lg border border-[#1e3a5f] p-6">
            <h2 class="text-xl font-bold text-white mb-4">Form Peminjaman</h2>
            
            <form action="{{ route('rentals.store', $game) }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Durasi Sewa</label>
                    <select name="rental_weeks" class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]">
                        <option value="1">1 Minggu - Rp {{ number_format($game->price_per_week, 0, ',', '.') }}</option>
                        <option value="2">2 Minggu - Rp {{ number_format($game->price_per_week * 2, 0, ',', '.') }}</option>
                        <option value="3">3 Minggu - Rp {{ number_format($game->price_per_week * 3, 0, ',', '.') }}</option>
                        <option value="4">4 Minggu - Rp {{ number_format($game->price_per_week * 4, 0, ',', '.') }}</option>
                    </select>
                </div>

                <div class="bg-[#0a1928] rounded-lg p-4 mb-6">
                    <h3 class="font-bold text-white mb-2">Ringkasan Pembayaran</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Harga Game/Minggu</span>
                            <span class="text-white">Rp {{ number_format($game->price_per_week, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between border-t border-[#1e3a5f] pt-2 mt-2">
                            <span class="font-bold text-white">Total yang Harus Dibayar</span>
                            <span class="font-bold text-[#4a9eff]" id="totalPrice">Rp {{ number_format($game->price_per_week, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('games.show', $game) }}" class="flex-1 bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-2 rounded-lg text-white transition">
                        Batal
                    </a>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2 rounded-lg text-white">
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const pricePerWeek = {{ $game->price_per_week }};
    const selectElement = document.querySelector('select[name="rental_weeks"]');
    const totalPriceSpan = document.getElementById('totalPrice');
    
    selectElement.addEventListener('change', function() {
        const weeks = parseInt(this.value);
        const total = pricePerWeek * weeks;
        totalPriceSpan.textContent = 'Rp ' + total.toLocaleString('id-ID');
    });
</script>
@endsection