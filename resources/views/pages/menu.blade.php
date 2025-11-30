@extends('layouts.app')

@section('title', 'Menu')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <!-- HEADER -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-red-700 drop-shadow">
            Menu Kami
        </h1>
        <p class="text-gray-600 text-sm md:text-base mt-2">
            Pilih menu favoritmu dan nikmati kelezatan rasa cireng yang menggugah selera
        </p>
        <div class="w-32 h-1 bg-red-700 mx-auto mt-4 rounded-full"></div>
    </div>

    @if($menus->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

            @foreach ($menus as $menu)
            <div class="relative bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">

                <!-- Menu Image -->
                <div class="w-full h-56 overflow-hidden">
                    @if ($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" 
                             alt="{{ $menu->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <img src="{{ asset('product.jpg') }}" 
                             alt="{{ $menu->name }}" 
                             class="w-full h-full object-cover">
                    @endif
                </div>

                <!-- Content -->
                <div class="p-5 text-center">
                    <h2 class="font-bold text-xl text-red-700 mb-2">
                        {{ $menu->name }}
                    </h2>

                    <p class="text-gray-700 text-sm mb-4 h-12 line-clamp-2">
                        {{ $menu->description ?? 'Kelezatan tanpa batas, cocok untuk semua selera!' }}
                    </p>

                    <div class="text-xl font-bold text-red-600 drop-shadow">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </div>

                    <!-- CTA Button -->
                    <a href="https://wa.me/628113943350?text=Halo%20saya%20ingin%20pesan%20{{ urlencode($menu->name) }}"
                       class="mt-4 inline-block bg-red-600 text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-red-700 transition">
                        Pesan Sekarang
                    </a>

                </div>
            </div>
            @endforeach

        </div>

    @else
        <p class="text-center text-red-700 font-semibold text-lg my-14">
            Menu belum tersedia.
        </p>
    @endif

</div>

@endsection
