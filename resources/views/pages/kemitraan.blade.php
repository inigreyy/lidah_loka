@extends('layouts.app')

@section('title', 'Kemitraan')

@section('content')

<!-- HERO BANNER -->
<section class="relative w-full bg-red-700 text-white pt-16 pb-20">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

        <div class="order-2 md:order-1 text-center md:text-left">
            <h2 class="text-3xl font-extrabold mb-4">Info Kemitraan</h2>
            <p class="text-lg leading-relaxed">
                Bergabunglah bersama Lidah Loka dan nikmati peluang usaha makanan dengan dukungan Premium!
            </p>

            <a href="https://wa.me/6281319433350"
               class="mt-5 inline-flex items-center gap-2 bg-white text-green-600 font-bold px-6 py-3 rounded-lg shadow hover:scale-105 transition">
                <img src="{{ asset('images/whatsapp.png') }}" class="w-6" alt="wa">
                +628158764271
            </a>
        </div>

        <div class="order-1 md:order-2 flex justify-center">
            <div class="relative">
                <img src="{{ asset('images/foto-owner.jpg') }}"
                     class="rounded-full w-60 h-60 object-cover border-4 border-yellow-400 shadow-xl">
            </div>
        </div>

    </div>
</section>



<!-- KONTEN KEMITRAAN -->
<section class="max-w-7xl mx-auto px-6 py-16">

    <h2 class="text-center text-3xl font-extrabold text-red-700 mb-8">
        Peluang Kemitraan Bersama Lidah Loka
    </h2>

    <p class="text-center text-gray-700 max-w-3xl mx-auto mb-12">
        Investasi terjangkau dengan keuntungan yang maksimal. Kami membuka peluang bagi Anda untuk mengembangkan bisnis restoran
        bertemakan makanan khas Timur Tengah dengan pendampingan penuh dan sistem profesional.
    </p>


    <!-- FITUR KEMITRAAN -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <!-- Card 1 -->
        <div class="bg-white shadow-lg p-8 rounded-2xl text-center hover:shadow-2xl transition">
            <div class="text-red-700 text-4xl mb-4">
                ⭐
            </div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">Investasi terjangkau</h3>
            <p class="text-gray-600">Modal dari 15–70 juta, sesuai kebutuhan konsep dan lokasi. ROI cepat dengan potensi cuan tinggi.</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white shadow-lg p-8 rounded-2xl text-center hover:shadow-2xl transition">
            <div class="text-red-700 text-4xl mb-4">
                ⚙️
            </div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">Pengelolaan Autopilot</h3>
            <p class="text-gray-600">Sistem sudah didesain autopilot sehingga mitra dapat fokus pada pengembangan usaha dengan lebih mudah.</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white shadow-lg p-8 rounded-2xl text-center hover:shadow-2xl transition">
            <div class="text-red-700 text-4xl mb-4">
                🍽️
            </div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">Varian menu beragam</h3>
            <p class="text-gray-600">Menu khas Timur Tengah lengkap dengan sentuhan rasa yang cocok untuk lidah Nusantara.</p>
        </div>

        <!-- Card 4 -->
        <div class="bg-white shadow-lg p-8 rounded-2xl text-center hover:shadow-2xl transition">
            <div class="text-red-700 text-4xl mb-4">
                📢
            </div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">Dukungan pemasaran</h3>
            <p class="text-gray-600">Konten, strategi digital marketing, branding sampai promo siap kami bantu sepenuhnya.</p>
        </div>

        <!-- Card 5 -->
        <div class="bg-white shadow-lg p-8 rounded-2xl text-center hover:shadow-2xl transition">
            <div class="text-red-700 text-4xl mb-4">
                🏪
            </div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">Tempat usaha</h3>
            <p class="text-gray-600">Mitra dapat memilih lokasi usaha dan kami bantu survei kelayakan area usaha anda.</p>
        </div>

        <!-- Card 6 (jika ingin seimbang layout)-->
        <div class="bg-white shadow-lg p-8 rounded-2xl text-center hover:shadow-2xl transition">
            <div class="text-red-700 text-4xl mb-4">
                👨‍🏫
            </div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">Pelatihan & SOP lengkap</h3>
            <p class="text-gray-600">Tim kami akan memberikan pelatihan dan SOP operasional yang siap digunakan.</p>
        </div>

    </div>


    <!-- CTA HUBUNGI -->
    <div class="text-center mt-16">
        <h3 class="font-bold text-xl text-gray-800 mb-3">Tertarik Bergabung?</h3>
        <p class="text-gray-600 mb-6">Hubungi Admin Kemitraan untuk informasi lengkap</p>

        <a href="https://wa.me/6281319433350"
           class="bg-green-600 text-white font-bold px-8 py-3 rounded-full shadow hover:bg-green-700 hover:scale-105 transition">
            Chat Admin Kemitraan
        </a>
    </div>

</section>

@endsection
