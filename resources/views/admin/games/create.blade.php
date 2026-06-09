@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-white">Tambah Game Baru</h1>
                <p class="text-gray-400 mt-2">Isi formulir di bawah untuk menambahkan game</p>
            </div>
            <a href="{{ route('admin.games.index') }}" class="bg-[#1e3a5f] hover:bg-[#2c5a8c] px-4 py-2 rounded-lg text-white transition">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] p-6 shadow-lg">
        <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Game -->
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-2 font-semibold">Nama Game <span class="text-red-400">*</span></label>
                    <input type="text" name="name" required 
                           class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]"
                           placeholder="Contoh: Grand Theft Auto V">
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-2 font-semibold">Deskripsi <span class="text-red-400">*</span></label>
                    <textarea name="description" required rows="5" 
                              class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]"
                              placeholder="Deskripsikan game ini..."></textarea>
                </div>

                <!-- Harga per Minggu -->
                <div>
                    <label class="block text-gray-300 mb-2 font-semibold">Harga per Minggu <span class="text-red-400">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-400">Rp</span>
                        <input type="number" name="price_per_week" required 
                               class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg pl-10 pr-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]"
                               placeholder="50000">
                    </div>
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-gray-300 mb-2 font-semibold">Stock <span class="text-red-400">*</span></label>
                    <input type="number" name="stock" required 
                           class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]"
                           placeholder="1">
                </div>

                <!-- Cover Image -->
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-2 font-semibold">Cover Image</label>
                    <input type="file" name="cover_image" accept="image/*"
                           class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#1e3a5f] file:text-white hover:file:bg-[#2c5a8c]">
                    <p class="text-gray-500 text-xs mt-1">Format: JPG, JPEG, PNG (Max 2MB)</p>
                </div>

                <!-- Download Link (Itch.io) -->
                <div>
                    <label class="block text-gray-300 mb-2 font-semibold">Link Download (Itch.io) <span class="text-red-400">*</span></label>
                    <input type="url" name="download_link" required 
                           class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]"
                           placeholder="https://itch.io/game/download">
                </div>

                <!-- Itch.io Link -->
                <div>
                    <label class="block text-gray-300 mb-2 font-semibold">Link Itch.io <span class="text-red-400">*</span></label>
                    <input type="url" name="itchio_link" required 
                           class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]"
                           placeholder="https://itch.io/game">
                </div>

                <!-- GitHub Link -->
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-2 font-semibold">Link GitHub <span class="text-red-400">*</span></label>
                    <input type="url" name="github_link" required 
                           class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#2c5a8c]"
                           placeholder="https://github.com/game">
                </div>

                <!-- Status Active -->
                <div class="md:col-span-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4">
                        <span class="text-gray-300">Aktifkan game (akan ditampilkan di halaman utama)</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <a href="{{ route('admin.games.index') }}" class="flex-1 bg-[#1e3a5f] hover:bg-[#2c5a8c] text-center px-4 py-2 rounded-lg text-white transition">
                    Batal
                </a>
                <button type="submit" class="flex-1 btn-primary px-4 py-2 rounded-lg text-white font-semibold">
                    + Tambah Game
                </button>
            </div>
        </form>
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