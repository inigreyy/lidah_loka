@extends('layouts.app')

@section('title', 'Blog')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <!-- HEADER -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-red-700 drop-shadow">
            Blog Kami
        </h1>
        <p class="text-gray-600 text-sm md:text-base mt-2">
            Baca artikel menarik tentang kuliner dan budaya Timur Tengah
        </p>
        <div class="w-32 h-1 bg-red-700 mx-auto mt-4 rounded-full"></div>
    </div>

    @if($blogs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach ($blogs as $blog)
            <div class="relative bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">

                <!-- Blog Image -->
                <div class="w-full h-56 overflow-hidden">
                    @if ($blog->image)
                        <img src="{{ $blog->image_url }}"
                             alt="{{ $blog->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <img src="{{ asset('blog.jpg') }}"
                             alt="{{ $blog->title }}"
                             class="w-full h-full object-cover">
                    @endif
                </div>

                <!-- Content -->
                <div class="p-5">
                    <h2 class="font-bold text-xl text-red-700 mb-2">
                        {{ $blog->title }}
                    </h2>

                    <p class="text-gray-700 text-sm mb-4 h-16 line-clamp-3">
                        {{ Str::limit($blog->content, 100) }}
                    </p>

                    <!-- CTA Button -->
                    <a href="{{ route('blog.show', $blog) }}"
                       class="inline-block text-white bg-red-600 px-5 py-2 rounded-full font-semibold hover:bg-red-700 transition">
                        Baca Selengkapnya
                    </a>

                </div>
            </div>
            @endforeach

        </div>

    @else
        <p class="text-center text-red-700 font-semibold text-lg my-14">
            Blog belum tersedia.
        </p>
    @endif

</div>

@endsection
