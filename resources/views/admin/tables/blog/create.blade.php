@extends('admin.layout.app')

@section('title', 'Add Blog')

@section('content')
<div class="bg-white p-6 shadow rounded border border-red-300 max-w-2xl mx-auto">

    <h2 class="text-2xl font-semibold mb-4 text-red-700">Add Blog</h2>

    <form action="{{ route('admin.tables.blog.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- NO / ID (AUTO – hanya ditampilkan, tidak bisa diisi) -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">No (Auto)</label>
            <input type="text" value="Auto Generated" disabled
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
        </div>

        <!-- Title -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full border border-red-300 rounded px-3 py-2 focus:ring-red-500 focus:border-red-500"
                   required>
            @error('title')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Content</label>
            <textarea name="content" rows="6"
                      class="w-full border border-red-300 rounded px-3 py-2 focus:ring-red-500 focus:border-red-500"
                      required>{{ old('content') }}</textarea>
            @error('content')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.tables.blog.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-700">
               Cancel
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Save
            </button>
        </div>

    </form>

</div>
@endsection
