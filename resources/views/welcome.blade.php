@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<!-- HERO SECTION -->
<section class="w-full bg-red-700 relative">
    <div class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 items-center gap-10 text-white">
        <div>
            <h1 class="text-5xl font-extrabold leading-tight mb-5">
                Lidah Loka
            </h1>
            <p class="text-lg leading-relaxed">
                Lidah Loka menghadirkan kelezatan camilan Nusantara melalui cireng renyah dengan tekstur kenyal sempurna dan cita rasa yang autentik. Dibuat dari bahan pilihan, setiap gigitan membawa sensasi gurih yang memanjakan lidah dan bikin ingin lagi.
            </p>
        </div>
        <div class="flex justify-center">
            <img src="{{ asset('images/lidah-loka.jpeg') }}" class="w-80 rounded-xl shadow-lg" alt="Hero Food">
        </div>
    </div>
</section>

<!-- NAVIGATION LINKS -->
<section class="w-full bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <a href="{{ url('/gallery') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                <h3 class="font-semibold text-red-700">Gallery</h3>
                <p class="text-sm text-gray-600">Lihat galeri kami</p>
            </a>
            <a href="{{ url('/kemitraan') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                <h3 class="font-semibold text-red-700">Kemitraan</h3>
                <p class="text-sm text-gray-600">Informasi kemitraan</p>
            </a>
            <a href="{{ url('/blog') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                <h3 class="font-semibold text-red-700">Blog</h3>
                <p class="text-sm text-gray-600">Artikel & berita</p>
            </a>
            <a href="{{ url('/kontak') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                <h3 class="font-semibold text-red-700">Kontak</h3>
                <p class="text-sm text-gray-600">Hubungi kami</p>
            </a>
        </div>
    </div>
</section>

<!-- RECOMMENDATION TITLE -->
<div class="flex justify-between items-center max-w-7xl mx-auto mt-16 mb-8 px-6">
    <h2 class="text-2xl font-bold text-red-700 tracking-wide">RECOMMENDATION</h2>
    <a href="{{ url('/menu') }}" class="text-red-700 font-semibold hover:text-red-900 transition">
        Lihat Semua Menu &rarr;
    </a>
</div>

<!-- PRODUCT LIST -->
<section class="max-w-7xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
    @forelse ($menus as $menu)
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-5 text-center">
            <img src="{{ $menu->image ? asset('storage/' . $menu->image) : asset('product.jpg') }}" 
                 class="w-full h-40 object-cover rounded-xl mb-4" alt="{{ $menu->name }}">
            <h3 class="font-bold text-red-700 text-lg mb-2">{{ $menu->name }}</h3>
            <p class="text-gray-600 mb-2">{{ Str::limit($menu->description, 60) }}</p>
            <span class="font-semibold text-gray-800">Rp {{ number_format($menu->price,0,',','.') }}</span>
        </div>
    @empty
        <p class="col-span-full text-center text-gray-600">Belum ada menu tersedia.</p>
    @endforelse
</section>

<!-- TESTIMONIAL SECTION -->
<section class="w-full bg-gray-100 mt-20 py-14">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-center text-2xl font-bold text-red-700 tracking-wide mb-10">
            WHAT THEY SAY
        </h2>
        @if(isset($testimonials) && $testimonials->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($testimonials as $testimonial)
                    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                        <div class="flex justify-center mb-4">
                            <img src="{{ $testimonial->photo_url ?? asset('default-user.png') }}"
                                 class="w-20 h-20 rounded-full object-cover border-2 border-red-600" alt="{{ $testimonial->name }}">
                        </div>
                        <p class="text-gray-600 italic leading-relaxed mb-4 text-center">
                            “{{ $testimonial->message }}”
                        </p>
                        <div class="text-center">
                            <h4 class="font-bold text-gray-800">{{ $testimonial->name }}</h4>
                            @if ($testimonial->position)
                                <span class="text-sm text-gray-500">{{ $testimonial->position }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-600">Belum ada testimonial</p>
        @endif
    </div>
</section>

<!-- ABOUT US SECTION -->
<section class="max-w-6xl mx-auto px-6 mt-20 text-center">
    <h2 class="text-2xl font-bold text-red-700 mb-6">ABOUT US</h2>
    <p class="text-gray-700 leading-relaxed max-w-3xl mx-auto">
        Kami hadir untuk memberikan pengalaman menikmati hidangan otentik Timur Tengah dengan cita rasa premium.
        Dengan bahan-bahan berkualitas dan resep turun-temurun, Lidah Loka berkomitmen menyajikan makanan yang memuaskan,
        mengenyangkan, dan penuh kehangatan.
    </p>
</section>

<!-- WHY CHOOSE US SECTION -->
<section class="max-w-6xl mx-auto mt-16 px-6 grid grid-cols-1 md:grid-cols-3 gap-10">
    <div class="bg-white p-6 rounded-xl shadow text-center">
        <h3 class="font-bold text-red-700 text-lg mb-3">Bahan Premium</h3>
        <p class="text-gray-600">Dipilih dengan kualitas terbaik untuk menghadirkan rasa yang otentik.</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow text-center">
        <h3 class="font-bold text-red-700 text-lg mb-3">Rasa Otentik</h3>
        <p class="text-gray-600">Rempah khas yang diracik oleh koki berpengalaman.</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow text-center">
        <h3 class="font-bold text-red-700 text-lg mb-3">Harga Bersahabat</h3>
        <p class="text-gray-600">Cocok untuk semua kalangan dengan porsi memuaskan.</p>
    </div>
</section>

<!-- GOOGLE MAPS SECTION -->
<section class="w-full mt-20 relative">
    <div class="relative w-full h-96">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.816666!3d-6.200000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x1234567890abcdef!2sJl.%20Contoh%20Kuliner%20No.%20123%2C%20Indonesia!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid"
            width="100%"
            height="100%"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
        <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Contoh+Kuliner+No.+123,+Indonesia"
           target="_blank"
           class="absolute inset-0 bg-transparent hover:bg-black hover:bg-opacity-10 transition-all duration-300 flex items-center justify-center">
            <div class="bg-white bg-opacity-90 px-6 py-3 rounded-lg shadow-lg text-center">
                <p class="text-gray-800 font-semibold">Klik untuk membuka di Google Maps</p>
                <p class="text-sm text-gray-600">Jl. Contoh Kuliner No. 123, Indonesia</p>
            </div>
        </a>
    </div>
    <!-- HOURS INFO -->
    <div class="w-full bg-red-700 text-white py-8 text-center">
        <h2 class="text-2xl font-bold mb-2">JAM OPERASIONAL</h2>
        <p class="text-lg">Senin – Minggu | 10:00 - 22:00</p>
    </div>
</section>

<!-- ORDER CTA SECTION -->
<section class="max-w-4xl mx-auto mt-16 mb-24 px-6 text-center">
    <h2 class="text-2xl font-bold text-red-700 mb-3">Pesan Sekarang!</h2>
    <p class="text-gray-600 mb-6">
        Nikmati kelezatan nasi kebuli dengan mudah. Klik tombol di bawah ini 👇
    </p>
    <a href="{{ url('/menu') }}"
       class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-lg text-lg font-bold transition">
        Lihat Menu & Order
    </a>
</section>

@endsection
