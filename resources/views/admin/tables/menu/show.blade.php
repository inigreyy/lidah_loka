@extends('admin.layout.app')

@section('title', 'Menu Details')

@section('content')
<h2 class="text-xl font-semibold text-red-900 mb-6">Menu Details</h2>

<div class="bg-white p-6 rounded shadow max-w-xl">
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-red-700">Name</h3>
        <p>{{ $menu->name }}</p>
    </div>

    <div class="mb-4">
        <h3 class="text-lg font-semibold text-red-700">Description</h3>
        <p>{{ $menu->description ? $menu->description : '-' }}</p>
    </div>

    <div class="mb-4">
        <h3 class="text-lg font-semibold text-red-700">Price</h3>
        <p>{{ number_format($menu->price, 2) }}</p>
    </div>

    <div class="mb-4">
        <h3 class="text-lg font-semibold text-red-700">Image</h3>
        @if($menu->image)
            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="h-48 w-48 object-cover rounded" />
        @else
            <span class="text-gray-500">No Image</span>
        @endif
    </div>

    <div class="flex space-x-4 mt-6">
        <a href="{{ route('admin.tables.menu.edit', $menu) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            Edit
        </a>
        <form action="{{ route('admin.tables.menu.destroy', $menu) }}" method="POST" onsubmit="return confirm('Are you sure want to delete this menu?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                Delete
            </button>
        </form>
        <a href="{{ route('admin.tables.menu.index') }}" class="text-red-600 hover:underline self-center">
            Back to list
        </a>
    </div>
</div>
@endsection
