@extends('layouts.app')

@section('title', $blog->title ?? 'Blog Detail')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-14">

    <!-- HEADER -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-red-700 drop-shadow">
            {{ $blog->title }}
        </h1>
        <p class="text-gray-600 text-sm md:text-base mt-2">
            Dipublikasikan pada {{ $blog->created_at->format('d M Y') }}
        </p>
        <div class="w-32 h-1 bg-red-700 mx-auto mt-4 rounded-full"></div>
    </div>

    <!-- BLOG IMAGE -->
    @if ($blog->image)
        <div class="mb-8">
            <img src="{{ $blog->image_url }}"
                 alt="{{ $blog->title }}"
                 class="w-full h-64 md:h-96 object-cover rounded-2xl shadow-lg">
        </div>
    @endif

    <!-- BLOG CONTENT -->
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="prose prose-lg max-w-none">
            {!! nl2br(e($blog->content)) !!}
        </div>
    </div>

    <!-- BACK BUTTON -->
    <div class="text-center mt-8">
        <a href="{{ route('blog') }}"
           class="inline-block bg-red-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-red-700 transition">
            Kembali ke Blog
        </a>
    </div>

</div>

@endsection
