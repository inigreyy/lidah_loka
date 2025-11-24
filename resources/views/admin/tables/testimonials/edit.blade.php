@extends('admin.layout.app')

@section('title', 'Edit Testimonial')

@section('content')
<div class="bg-white p-6 shadow rounded border border-red-300 max-w-2xl mx-auto">

    <h2 class="text-2xl font-semibold mb-4 text-red-700">Edit Testimonial</h2>

    <form action="{{ route('admin.tables.testimonials.update', $testimonial) }}" 
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Photo -->
        @if ($testimonial->photo)
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Current Photo</label>
            <img src="{{ asset('storage/' . $testimonial->photo) }}" 
                 class="h-24 w-24 object-cover rounded border">
        </div>
        @endif

        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Change Photo (optional)</label>
            <input type="file" name="photo"
                   class="w-full border border-red-300 rounded px-3 py-2 bg-white focus:ring-red-500 focus:border-red-500"
                   accept="image/*">
            @error('photo')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Name -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Name</label>
            <input type="text" name="name" 
                   value="{{ old('name', $testimonial->name) }}"
                   class="w-full border border-red-300 rounded px-3 py-2 focus:ring-red-500 focus:border-red-500"
                   required>
            @error('name')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Message -->
        <div class="mb-4">
            <label class="block font-medium text-red-700 mb-1">Message</label>
            <textarea name="message" rows="4"
                      class="w-full border border-red-300 rounded px-3 py-2 focus:ring-red-500 focus:border-red-500"
                      required>{{ old('message', $testimonial->message) }}</textarea>
            @error('message')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.tables.testimonials.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-700">
               Back
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Update
            </button>
        </div>

    </form>

</div>
@endsection
