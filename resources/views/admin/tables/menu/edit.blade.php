@extends('admin.layout.app')

@section('title', 'Edit Menu')

@section('content')
<h2 class="text-xl font-semibold text-red-900 mb-6">Edit Menu</h2>

@if ($errors->any())
    <div class="mb-4 p-3 bg-red-200 text-red-700 rounded">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.tables.menu.update', $menu) }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-lg">
    @csrf
    @method('PUT')

    <div>
        <label for="name" class="block text-red-700 font-semibold mb-1">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}" class="w-full border border-red-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600"/>
    </div>

    <div>
        <label for="description" class="block text-red-700 font-semibold mb-1">Description</label>
        <textarea id="description" name="description" rows="4" class="w-full border border-red-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600">{{ old('description', $menu->description) }}</textarea>
    </div>

    <div>
        <label for="price" class="block text-red-700 font-semibold mb-1">Price</label>
        <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}" step="0.01" min="0" class="w-full border border-red-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600"/>
    </div>

    <div>
        <label for="image" class="block text-red-700 font-semibold mb-1">Image (optional)</label>
        @if($menu->image)
            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="h-24 w-24 object-cover rounded mb-2" />
        @endif
        <input type="file" id="image" name="image" class="w-full border border-red-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600"/>
    </div>

    <div>
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded">
            Update Menu
        </button>
        <a href="{{ route('admin.tables.menu.index') }}" class="ml-4 text-red-600 hover:underline">Cancel</a>
    </div>
</form>
@endsection
