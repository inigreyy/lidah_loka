@extends('layouts.app')

@section('title', 'Blog')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-red-700 drop-shadow">
            Blog & Artikel
        </h1>
        <p class="text-gray-600 mt-2 text-sm md:text-base">
            Temukan informasi menarik seputar kuliner Timur Tengah & Abu Naam
        </p>
        <div class="w-32 h-1 bg-red-700 mt-4 mx-auto rounded-full"></div>
    </div>

    <!-- Blog List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

        @foreach (range(1, 6) as $blog)
        <article class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

            <!-- Thumbnail -->
            <div class="h-48 w-full overflow-hidden">
                <img src="https://picsum.photos/600/400?random={{ $blog }}"
                     class="w-full h-full object-cover"
                     alt="Blog Thumbnail">
            </div>

            <!-- Content -->
            <div class="p-5">

                <!-- Category -->
                <span class="bg-red-100 text-red-700 text-xs px-3 py-1 rounded-full font-semibold">
                    Kuliner
                </span>

                <h2 class="font-bold text-xl text-gray-900 mt-3 mb-2 hover:text-red-700 transition">
                    Judul Artikel {{ $blog }}
                </h2>

                <p class="text-gray-600 text-sm mb-4">
                    Ini adalah cuplikan singkat artikel untuk menarik perhatian pembaca. Klik untuk membaca selengkapnya...
                </p>

                <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                    <span>📅 23 Nov 2025</span>
                    <span>✍️ Admin</span>
                </div>

                <!-- CTA -->
                <a href="#"
                   class="inline-block text-white bg-red-600 px-5 py-2 rounded-full font-semibold hover:bg-red-700 transition">
                    Baca Selengkapnya
                </a>

            </div>

        </article>
        @endforeach

    </div>

</div>

@endsection
