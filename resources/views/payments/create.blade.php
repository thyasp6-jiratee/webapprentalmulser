@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Konfirmasi Pembayaran</h1>
        <p class="text-gray-400 mt-2">Pilih metode pembayaran dan selesaikan transaksi Anda</p>
    </div>

    <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
        <!-- Detail Rental -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-white mb-4">Detail Peminjaman</h2>
            <div class="bg-[#0a1928] rounded-lg p-4 space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-400">Game</span>
                    <span class="text-white font-bold">{{ $rental->game->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Durasi Sewa</span>
                    <span class="text-white">{{ now()->diffInWeeks($rental->expiry_date) }} Minggu</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Harga per Minggu</span>
                    <span class="text-white">Rp {{ number_format($rental->game->price_per_week, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-[#1e3a5f]">
                    <span class="text-gray-400 font-bold">Total yang Harus Dibayar</span>
                    <span class="text-[#4a9eff] font-bold text-xl">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Pilihan Metode Pembayaran -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-white mb-4">Pilih Metode Pembayaran</h2>
            
            <form action="{{ route('payments.store', $rental) }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <!-- Bank Transfer -->
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="bank_transfer" class="hidden peer" onchange="togglePaymentMethod()">
                        <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-4 peer-checked:border-[#4a9eff] peer-checked:bg-[#1e3a5f]/30 transition">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">🏦</span>
                                <div>
                                    <p class="font-bold text-white">Bank Transfer</p>
                                    <p class="text-gray-400 text-sm">BCA, Mandiri, BNI, BRI</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Dana -->
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="dana" class="hidden peer" onchange="togglePaymentMethod()">
                        <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-4 peer-checked:border-[#4a9eff] peer-checked:bg-[#1e3a5f]/30 transition">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">💙</span>
                                <div>
                                    <p class="font-bold text-white">Dana</p>
                                    <p class="text-gray-400 text-sm">E-Wallet</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- OVO -->
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="ovo" class="hidden peer" onchange="togglePaymentMethod()">
                        <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-4 peer-checked:border-[#4a9eff] peer-checked:bg-[#1e3a5f]/30 transition">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">💜</span>
                                <div>
                                    <p class="font-bold text-white">OVO</p>
                                    <p class="text-gray-400 text-sm">E-Wallet</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- GoPay -->
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="gopay" class="hidden peer" onchange="togglePaymentMethod()">
                        <div class="bg-[#0a1928] border-2 border-[#1e3a5f] rounded-lg p-4 peer-checked:border-[#4a9eff] peer-checked:bg-[#1e3a5f]/30 transition">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">💚</span>
                                <div>
                                    <p class="font-bold text-white">GoPay</p>
                                    <p class="text-gray-400 text-sm">Gojek</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Detail Bank Transfer (hidden by default) -->
                <div id="bankTransferDetails" class="mb-6 hidden">
                    <div class="bg-[#0a1928] rounded-lg p-4 border border-[#1e3a5f]">
                        <h3 class="font-bold text-white mb-3">Informasi Bank Transfer</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Bank</span>
                                <span class="text-white font-bold">Bank Central Asia (BCA)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Nomor Rekening</span>
                                <span class="text-white font-bold">1234567890</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Atas Nama</span>
                                <span class="text-white font-bold">GameRhub Official</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Kode Unik</span>
                                <span class="text-white font-bold">#{{ $rental->id }}</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-gray-300 mb-2 font-semibold">Upload Bukti Transfer</label>
                            <input type="file" name="payment_proof" 
                                   class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#1e3a5f] file:text-white hover:file:bg-[#2c5a8c]">
                            <p class="text-gray-500 text-xs mt-1">Format: JPG, JPEG, PNG (Max 2MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Detail E-Wallet (hidden by default) -->
                <div id="ewalletDetails" class="mb-6 hidden">
                    <div class="bg-[#0a1928] rounded-lg p-4 border border-[#1e3a5f]">
                        <h3 class="font-bold text-white mb-3">Informasi Pembayaran E-Wallet</h3>
                        <div class="space-y-2 text-sm mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Metode</span>
                                <span class="text-white font-bold" id="selectedEwallet">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Kode Unik</span>
                                <span class="text-white font-bold">#{{ $rental->id }}</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2 font-semibold">Nomor HP E-Wallet</label>
                            <input type="text" name="ewallet_phone" placeholder="Contoh: 081234567890" 
                                   class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]">
                            <p class="text-gray-500 text-xs mt-1">Masukkan nomor HP yang terdaftar di E-Wallet Anda</p>
                            <p class="text-yellow-400 text-xs mt-2">⚠️ Setelah konfirmasi, admin akan menghubungi Anda untuk proses pembayaran</p>
                        </div>
                    </div>
                </div>

                <div class="bg-yellow-500/10 border border-yellow-500 rounded-lg p-4 mb-6">
                    <p class="text-yellow-400 text-sm">
                        ⚠️ <strong>Penting:</strong> 
                        Transfer sesuai dengan total yang harus dibayar. 
                        Sertakan kode unik pada keterangan transfer.
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('rentals.my-rentals') }}" class="flex-1 bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-3 rounded-lg text-white transition font-semibold">
                        Kembali
                    </a>
                    <button type="submit" class="flex-1 btn-primary px-4 py-3 rounded-lg text-white font-semibold">
                        Konfirmasi Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePaymentMethod() {
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
        const bankDetails = document.getElementById('bankTransferDetails');
        const ewalletDetails = document.getElementById('ewalletDetails');
        const selectedEwalletSpan = document.getElementById('selectedEwallet');
        
        if (!selectedMethod) return;
        
        const method = selectedMethod.value;
        
        // Hide both first
        bankDetails.classList.add('hidden');
        ewalletDetails.classList.add('hidden');
        
        // Show based on selection
        if (method === 'bank_transfer') {
            bankDetails.classList.remove('hidden');
        } else if (['dana', 'ovo', 'gopay', 'shopeepay'].includes(method)) {
            ewalletDetails.classList.remove('hidden');
            
            // Set E-Wallet name
            let ewalletName = '';
            switch(method) {
                case 'dana': ewalletName = 'Dana'; break;
                case 'ovo': ewalletName = 'OVO'; break;
                case 'gopay': ewalletName = 'GoPay'; break;
                case 'shopeepay': ewalletName = 'ShopeePay'; break;
            }
            selectedEwalletSpan.textContent = ewalletName;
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