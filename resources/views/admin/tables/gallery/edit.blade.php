@extends('admin.layout.app')

@section('title', 'Edit Gallery')

@section('content')
<div class="bg-white p-6 shadow rounded border border-red-300 max-w-2xl mx-auto">

    <h2 class="text-2xl font-semibold mb-4 text-red-700">Edit Gallery</h2>

    <form action="{{ route('admin.tables.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- NO / ID (AUTO – hanya ditampilkan, tidak bisa diisi) -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">No</label>
            <input type="text" value="{{ $gallery->id }}" disabled
                   class="w-full border border-gray-300 bg-gray-100 rounded px-3 py-2 cursor-not-allowed">
        </div>

        <!-- Image -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Image (optional)</label>
            <input type="file" name="image"
                   class="w-full border border-red-300 rounded px-3 py-2 bg-white focus:ring-red-500 focus:border-red-500"
                   accept="image/*">
            @error('image')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
            @if($gallery->image)
                <div class="mt-2">
                    <img src="{{ $gallery->image_url }}" alt="Current Image" class="h-20 w-20 object-cover rounded">
                    <p class="text-sm text-gray-600 mt-1">Current image. Upload a new one to replace.</p>
                </div>
            @endif
        </div>

        <!-- Title -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $gallery->title) }}"
                   class="w-full border border-red-300 rounded px-3 py-2 focus:ring-red-500 focus:border-red-500"
                   required>
            @error('title')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Description (optional)</label>
            <textarea name="description" rows="4"
                      class="w-full border border-red-300 rounded px-3 py-2 focus:ring-red-500 focus:border-red-500">{{ old('description', $gallery->description) }}</textarea>
            @error('description')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.tables.gallery.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-700">
               Cancel
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Update
            </button>
        </div>

    </form>

</div>
@endsection
