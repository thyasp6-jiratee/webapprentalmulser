@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">📋 Ringkasan Pesanan</h1>
        <p class="text-gray-400 mt-2">Konfirmasi pesanan dan pilih metode pembayaran</p>
    </div>

    @if(!empty($cart) && count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Daftar Game -->
            <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
                <h2 class="text-xl font-bold text-white mb-4">Game yang Disewa</h2>
                <div class="space-y-3">
                    @foreach($cart as $item)
                    <div class="flex justify-between items-center pb-2 border-b border-[#1e3a5f]">
                        <div>
                            <p class="text-white font-medium">{{ $item['name'] }}</p>
                            <p class="text-gray-400 text-sm">{{ $item['weeks'] }} minggu x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        <p class="text-[#4a9eff] font-bold">Rp {{ number_format($item['price'] * $item['weeks'], 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                    
                    <div class="flex justify-between items-center pt-3 mt-2 border-t border-[#1e3a5f]">
                        <span class="text-white font-bold text-lg">Total</span>
                        <span class="text-[#4a9eff] font-bold text-2xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Form Pembayaran -->
            <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
                <h2 class="text-xl font-bold text-white mb-4">Metode Pembayaran</h2>
                
                <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Pilihan Metode -->
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer" class="hidden peer" onchange="toggleMethod()">
                            <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-3 peer-checked:border-[#4a9eff] text-center">
                                🏦 Bank Transfer
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="dana" class="hidden peer" onchange="toggleMethod()">
                            <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-3 peer-checked:border-[#4a9eff] text-center">
                                💙 Dana
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="ovo" class="hidden peer" onchange="toggleMethod()">
                            <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-3 peer-checked:border-[#4a9eff] text-center">
                                💜 OVO
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="gopay" class="hidden peer" onchange="toggleMethod()">
                            <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-3 peer-checked:border-[#4a9eff] text-center">
                                💚 GoPay
                            </div>
                        </label>
                    </div>
                    
                    <!-- Detail Bank Transfer -->
                    <div id="bankDetails" class="hidden mb-4 p-3 bg-[#0a1928] rounded-lg">
                        <p class="text-gray-400 text-sm mb-2">Transfer ke rekening:</p>
                        <p class="text-white">🏦 BCA - 1234567890 (GameRhub Official)</p>
                        <p class="text-yellow-400 text-xs mt-2">Upload bukti transfer setelah pembayaran</p>
                        <input type="file" name="payment_proof" class="mt-2 w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-3 py-1 text-white text-sm">
                    </div>
                    
                    <!-- Detail E-Wallet -->
                    <div id="ewalletDetails" class="hidden mb-4">
                        <input type="text" name="ewallet_phone" placeholder="Masukkan nomor HP E-Wallet" 
                               class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white">
                        <p class="text-gray-500 text-xs mt-1">Admin akan menghubungi Anda untuk proses pembayaran</p>
                    </div>
                    
                    <div class="flex gap-3 mt-4">
                        <a href="{{ route('cart.index') }}" class="flex-1 bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-2 rounded-lg text-white transition">
                            ← Kembali ke Keranjang
                        </a>
                        <button type="submit" class="flex-1 btn-primary px-4 py-2 rounded-lg text-white font-semibold">
                            ✅ Konfirmasi & Bayar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="bg-[#0d2840] rounded-xl p-12 text-center border border-[#1e3a5f]">
            <div class="text-6xl mb-4">🛒</div>
            <h3 class="text-xl font-bold text-white mb-2">Keranjang Kosong</h3>
            <p class="text-gray-400 mb-6">Tidak ada game yang akan di-checkout</p>
            <a href="{{ route('games.index') }}" class="btn-primary inline-block px-6 py-2 rounded-lg text-white">
                🎮 Lihat Game Sekarang
            </a>
        </div>
    @endif
</div>

<script>
function toggleMethod() {
    const selected = document.querySelector('input[name="payment_method"]:checked');
    const bankDetails = document.getElementById('bankDetails');
    const ewalletDetails = document.getElementById('ewalletDetails');
    
    bankDetails.classList.add('hidden');
    ewalletDetails.classList.add('hidden');
    
    if (selected) {
        if (selected.value === 'bank_transfer') {
            bankDetails.classList.remove('hidden');
        } else if (['dana', 'ovo', 'gopay', 'shopeepay'].includes(selected.value)) {
            ewalletDetails.classList.remove('hidden');
        }
    }
}
</script>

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