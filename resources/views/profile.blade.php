@extends('layouts.app')

@section('title', 'Profil Kami')

@section('content')

<!-- HERO SECTION -->
<section class="w-full bg-red-700 relative">
    <div class="max-w-7xl mx-auto px-6 py-20 flex flex-col items-center justify-center text-white">
        <h1 class="text-5xl font-extrabold mb-3 tracking-wider drop-shadow-lg">ABU NAAM</h1>
        <p class="text-center max-w-3xl text-lg leading-relaxed">
            Hadir membawa cita rasa khas Timur Tengah. Dengan bumbu otentik pilihan serta 
            kualitas bahan premium menjadikan setiap hidangan penuh kenikmatan.
        </p>
        <img src="/hero-food.png" class="w-72 mt-8 rounded-xl shadow-xl" alt="">
    </div>
</section>


<!-- INFORMATION AREA -->
<section class="max-w-7xl mx-auto px-6 mt-14 grid grid-cols-1 md:grid-cols-2 gap-10">

    {{-- TENTANG KAMI --}}
    <div class="bg-white border rounded-xl shadow p-6">
        <h2 class="text-red-700 font-bold text-lg mb-3 border-b pb-2">Tentang Kami</h2>
        <p class="text-gray-700 leading-relaxed">
            Abu Naam berkomitmen menyajikan hidangan dengan rempah yang kuat dan rasa otentik 
            khas Timur Tengah seperti kebuli, mandi, dan berbagai varian nasi berbumbu.
            <br><br>
            Kami mengutamakan kualitas premium mulai dari pemilihan bahan baku 
            hingga standar kebersihan dan penyajian demi memberikan pengalaman terbaik.
        </p>
    </div>

    {{-- VISI MISI --}}
    <div class="bg-white border rounded-xl shadow p-6">
        <h2 class="text-red-700 font-bold text-lg mb-3 border-b pb-2">Visi & Misi</h2>
        <ul class="list-disc list-inside text-gray-700 space-y-2">
            <li>Menjadi restoran nasi berbumbu terbaik di Indonesia</li>
            <li>Menyajikan cita rasa autentik dan berkualitas premium</li>
            <li>Memberikan pelayanan terbaik dan cepat</li>
            <li>Mengembangkan jaringan mitra di seluruh Indonesia</li>
        </ul>
    </div>

</section>


<!-- WHY CHOOSE US -->
<section class="max-w-7xl mx-auto px-6 mt-14 text-center">
    <h2 class="text-3xl font-bold text-red-700 mb-10">Mengapa Memilih Abu Naam?</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

        <div class="bg-white p-6 rounded-xl shadow border">
            <h4 class="font-bold text-gray-700 mb-2">Bahan Premium</h4>
            <p class="text-gray-600 text-sm">
                Kami menggunakan daging segar berkualitas dengan rempah otentik.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border">
            <h4 class="font-bold text-gray-700 mb-2">Chef Berpengalaman</h4>
            <p class="text-gray-600 text-sm">
                Dimasak oleh chef terbaik di bidang masakan Timur Tengah.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border">
            <h4 class="font-bold text-gray-700 mb-2">Rasa Konsisten</h4>
            <p class="text-gray-600 text-sm">
                Standar resep yang seragam menghadirkan rasa yang selalu sama nikmatnya.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border">
            <h4 class="font-bold text-gray-700 mb-2">Proses Higienis</h4>
            <p class="text-gray-600 text-sm">
                Setiap proses pengolahan dijamin bersih & sesuai SOP.
            </p>
        </div>

    </div>
</section>


<!-- GALLERY SECTION -->
@if($galleries->count() > 0)
<section class="max-w-7xl mx-auto px-6 mt-14">
    <h2 class="text-3xl font-bold text-red-700 mb-10 text-center">Galeri Kami</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($galleries as $gallery)
        <div class="bg-white rounded-xl shadow border overflow-hidden">
            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}"
                 class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $gallery->title }}</h3>
                <p class="text-gray-600 text-sm">{{ \Illuminate\Support\Str::limit($gallery->description, 100) }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif


<!-- CTA -->
<section class="text-center my-20">
    <a href="https://wa.me/628113943350" target="_blank"
       class="bg-red-600 text-white px-8 py-3 rounded-full font-bold text-lg hover:bg-red-700 transition">
        Hubungi Kami untuk Kemitraan
    </a>
</section>

@endsection
