@extends('admin.layout.app')

@section('title', 'View Testimonial')

@section('content')
<div class="bg-white p-6 shadow rounded border border-red-300 max-w-xl mx-auto">

    <h2 class="text-2xl font-semibold text-red-700 mb-4">Testimonial Detail</h2>

    <!-- Photo -->
    @if ($testimonial->photo)
        <div class="flex justify-center mb-4">
            <img src="{{ asset('storage/' . $testimonial->photo) }}" 
                 class="w-28 h-28 object-cover rounded-full border shadow">
        </div>
    @endif

    <div class="space-y-4 text-gray-800">

        <!-- Name -->
        <div>
            <p class="text-sm font-semibold text-red-700">Name</p>
            <p class="text-lg">{{ $testimonial->name }}</p>
        </div>

        <!-- Message -->
        <div>
            <p class="text-sm font-semibold text-red-700">Message</p>
            <div class="p-3 bg-red-50 rounded">
                {{ $testimonial->message }}
            </div>
        </div>

    </div>

    <div class="mt-6 flex justify-between">
        <a href="{{ route('admin.tables.testimonials.index') }}"
           class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-700">
           Back
        </a>

        <a href="{{ route('admin.tables.testimonials.edit', $testimonial) }}"
           class="px-4 py-2 bg-red-600 rounded hover:bg-red-700 text-white">
           Edit
        </a>
    </div>

</div>
@endsection
