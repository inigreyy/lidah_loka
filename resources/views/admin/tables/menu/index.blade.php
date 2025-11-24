@extends('admin.layout.app')

@section('title', 'Menu List')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-xl font-semibold text-red-900">Menu List</h2>
    <a href="{{ route('admin.tables.menu.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
        Add New Menu
    </a>
</div>

@if(session('success'))
    <div class="mb-4 p-3 text-green-800 bg-green-200 rounded">
        {{ session('success') }}
    </div>
@endif

<table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
    <thead class="bg-red-700 text-white">
        <tr>
            <th class="py-3 px-6 text-left">Name</th>
            <th class="py-3 px-6 text-left">Description</th>
            <th class="py-3 px-6 text-right">Price</th>
            <th class="py-3 px-6 text-center">Image</th>
            <th class="py-3 px-6 text-center">Actions</th>
        </tr>
    </thead>
    <tbody class="text-gray-700">
        @forelse($menus as $menu)
        <tr class="border-b border-gray-200 hover:bg-red-50">
            <td class="py-3 px-6">{{ $menu->name }}</td>
            <td class="py-3 px-6">{{ Str::limit($menu->description, 50) }}</td>
            <td class="py-3 px-6 text-right">{{ number_format($menu->price, 2) }}</td>
            <td class="py-3 px-6 text-center">
                @if($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="h-12 w-12 object-cover rounded"/>
                @else
                <span class="text-gray-400">No Image</span>
                @endif
            </td>
            <td class="py-3 px-6 text-center whitespace-nowrap">
                
                {{-- Aksi View/Show (Ikon Mata) --}}
                <a href="{{ route('admin.tables.menu.show', $menu) }}" 
                   class="text-blue-600 hover:text-blue-800 mr-2" title="View">
                    <i class="bi bi-eye-fill"></i>
                </a>
                
                {{-- Aksi Edit (Ikon Pensil) --}}
                <a href="{{ route('admin.tables.menu.edit', $menu) }}" 
                   class="text-yellow-600 hover:text-yellow-800 mr-2" title="Edit">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                
                {{-- Aksi Delete (Ikon Sampah) --}}
                <form action="{{ route('admin.tables.menu.destroy', $menu) }}" 
                      method="POST" 
                      class="inline-block" 
                      onsubmit="return confirm('Are you sure want to delete this menu?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="py-4 text-center text-gray-500">No menu items found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection