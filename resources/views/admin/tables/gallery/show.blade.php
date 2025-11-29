@extends('admin.layout.app')

@section('title', 'View Gallery')

@section('content')
<div class="bg-white p-6 shadow rounded border border-red-300 max-w-2xl mx-auto">

    <h2 class="text-2xl font-semibold mb-4 text-red-700">View Gallery</h2>

    <div class="space-y-4">

        <!-- ID -->
        <div>
            <label class="block font-medium text-red-700 mb-1">ID</label>
            <p class="w-full border border-gray-300 bg-gray-100 rounded px-3 py-2">{{ $gallery->id }}</p>
        </div>

        <!-- Image -->
        <div>
            <label class="block font-medium text-red-700 mb-1">Image</label>
            @if($gallery->image)
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="h-32 w-32 object-cover rounded shadow">
            @else
                <p class="text-gray-500">No image uploaded.</p>
            @endif
        </div>

        <!-- Title -->
        <div>
            <label class="block font-medium text-red-700 mb-1">Title</label>
            <p class="w-full border border-gray-300 bg-gray-100 rounded px-3 py-2">{{ $gallery->title }}</p>
        </div>

        <!-- Description -->
        <div>
            <label class="block font-medium text-red-700 mb-1">Description</label>
            <p class="w-full border border-gray-300 bg-gray-100 rounded px-3 py-2">{{ $gallery->description ?: 'No description' }}</p>
        </div>

        <!-- Created At -->
        <div>
            <label class="block font-medium text-red-700 mb-1">Created At</label>
            <p class="w-full border border-gray-300 bg-gray-100 rounded px-3 py-2">{{ $gallery->created_at->format('d M Y H:i') }}</p>
        </div>

        <!-- Updated At -->
        <div>
            <label class="block font-medium text-red-700 mb-1">Updated At</label>
            <p class="w-full border border-gray-300 bg-gray-100 rounded px-3 py-2">{{ $gallery->updated_at->format('d M Y H:i') }}</p>
        </div>

    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end gap-3">
        <a href="{{ route('admin.tables.gallery.index') }}"
           class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-700">
           Back to List
        </a>

        <a href="{{ route('admin.tables.gallery.edit', $gallery) }}"
           class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
           Edit
        </a>
    </div>

</div>
@endsection
