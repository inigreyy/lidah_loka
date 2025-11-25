@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- HERO SECTION --}}
<div class="relative w-full bg-red-700 py-20 overflow-hidden"
     style="background-image: url('/pattern-red.png'); background-size: cover; background-position: center;">

    {{-- Dekorasi Gambar Kiri --}}
    <img src="/food-hero.png" class="absolute left-10 bottom-0 w-52" alt="Food">

    {{-- Judul --}}
    <div class="text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold text-yellow-300 drop-shadow-lg"
            style="font-family: 'Bebas Neue', sans-serif;">
            LIDAH
        </h1>
        <h1 class="text-5xl md:text-6xl font-extrabold text-yellow-300 drop-shadow-lg -mt-3"
            style="font-family: 'Bebas Neue', sans-serif;">
            LOKA
        </h1>
    </div>

</div>

{{-- CONTACT WRAPPER --}}
<div class="max-w-7xl mx-auto px-6 py-14">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        {{-- CONTACT INFO --}}
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
            
            <h3 class="text-xs font-semibold text-yellow-600 uppercase mb-2">Hubungi Kami</h3>
            <p class="font-bold text-red-700 text-xl mb-4">Lidah Loka</p>
            <p class="text-gray-600 text-sm mb-6">
                Jika Anda mempunyai pertanyaan, silakan menghubungi kami melalui formulir kontak.
            </p>

            {{-- PHONE --}}
            <div class="flex items-center gap-3 mb-5">
                <div class="bg-red-600 text-white w-10 h-10 flex items-center justify-center rounded-lg">
                    📞
                </div>
                <div class="text-gray-700">
                    <p class="text-sm font-semibold">Telepon</p>
                    <p class="text-sm">0811234567890</p>
                </div>
            </div>

            {{-- ADDRESS --}}
            <div class="flex items-center gap-3 mb-5">
                <div class="bg-red-600 text-white w-10 h-10 flex items-center justify-center rounded-lg">
                    📍
                </div>
                <div class="text-gray-700">
                    <p class="text-sm font-semibold">Alamat</p>
                    <p class="text-sm">Cabang 1: Jl. Raya Puncak, Cisarua - Bogor.</p>
                </div>
            </div>

            {{-- EMAIL --}}
            <div class="flex items-center gap-3">
                <div class="bg-red-600 text-white w-10 h-10 flex items-center justify-center rounded-lg">
                    ✉️
                </div>
                <div class="text-gray-700 break-all">
                    <p class="text-sm font-semibold">Email</p>
                    <p class="text-sm">abunaam01@gmail.com</p>
                </div>
            </div>

        </div>

        {{-- FORM --}}
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-800 mb-5">
                Atau tinggalkan pesan anda disini
            </h3>
            
            <form action="#" method="POST" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="Nama"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                <input type="email" name="email" placeholder="E-mail"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                <input type="text" name="phone" placeholder="Nomor Hp"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <textarea name="message" rows="5" placeholder="Pesan"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea>

                <button type="submit"
                    class="bg-red-600 text-white px-6 py-2 rounded-md font-semibold text-sm hover:bg-red-700 transition">
                    Kirim Pesan
                </button>
            </form>
        </div>

    </div>
</div>

{{-- YELLOW PATTERN --}}
<div class="w-full h-24 bg-yellow-400"
     style="background-image: url('/pattern-yellow.png'); background-size: cover;"></div>

@endsection
