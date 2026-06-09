@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">🛒 Keranjang Belanja</h1>
        <p class="text-gray-400 mt-2">Review game yang akan Anda sewa</p>
    </div>

    @if(!empty($cart) && count($cart) > 0)
        <div class="space-y-4">
            @foreach($cart as $id => $item)
            <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-4 shadow-lg">
                <div class="flex flex-wrap gap-4 items-center">
                    <!-- Gambar -->
                    <div class="w-20 h-20 flex-shrink-0">
                        @if($item['cover_image'])
                            <img src="{{ Storage::url($item['cover_image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <div class="w-full h-full bg-[#1e3a5f] rounded-lg flex items-center justify-center text-2xl">🎮</div>
                        @endif
                    </div>
                    
                    <!-- Info Game -->
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-white">{{ $item['name'] }}</h3>
                        <p class="text-[#4a9eff] text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}/minggu</p>
                    </div>
                    
                    <!-- Durasi -->
                    <div class="w-32">
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <select name="weeks" class="bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-2 py-1 text-white text-sm">
                                <option value="1" {{ $item['weeks'] == 1 ? 'selected' : '' }}>1 minggu</option>
                                <option value="2" {{ $item['weeks'] == 2 ? 'selected' : '' }}>2 minggu</option>
                                <option value="3" {{ $item['weeks'] == 3 ? 'selected' : '' }}>3 minggu</option>
                                <option value="4" {{ $item['weeks'] == 4 ? 'selected' : '' }}>4 minggu</option>
                            </select>
                            <button type="submit" class="text-[#4a9eff] hover:text-blue-300 text-sm">Update</button>
                        </form>
                    </div>
                    
                    <!-- Subtotal -->
                    <div class="w-36 text-right">
                        <p class="text-white font-bold">
                            Rp {{ number_format($item['price'] * $item['weeks'], 0, ',', '.') }}
                        </p>
                    </div>
                    
                    <!-- Hapus -->
                    <div>
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('Hapus game ini dari keranjang?')">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Total & Checkout -->
        <div class="mt-6 bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-400 text-lg">Total yang Harus Dibayar:</span>
                <span class="text-3xl font-bold text-[#4a9eff]">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('games.index') }}" class="flex-1 bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-3 rounded-lg text-white transition">
                    🎮 Lanjut Belanja
                </a>
                <a href="{{ route('checkout.summary') }}" class="flex-1 btn-primary text-center px-4 py-3 rounded-lg text-white font-semibold">
                    ✅ Checkout Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="bg-[#0d2840] rounded-xl p-12 text-center border border-[#1e3a5f]">
            <div class="text-6xl mb-4">🛒</div>
            <h3 class="text-xl font-bold text-white mb-2">Keranjang Kosong</h3>
            <p class="text-gray-400 mb-6">Belum ada game yang ditambahkan ke keranjang</p>
            <a href="{{ route('games.index') }}" class="btn-primary inline-block px-6 py-2 rounded-lg text-white">
                Lihat Game Sekarang
            </a>
        </div>
    @endif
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