@extends('admin.layout.app')

@section('title', 'Galleries List')

@section('content')
<div class="overflow-x-auto bg-white rounded shadow p-4 mb-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-red-900">Galleries List</h2>
        <a href="{{ route('admin.tables.gallery.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition">
            Add New Gallery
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
                <th class="py-3 px-6 text-left">No</th>
                <th class="py-3 px-6 text-center">Image</th>
                <th class="py-3 px-6 text-left">Title</th>
                <th class="py-3 px-6 text-left">Description</th>
                <th class="py-3 px-6 text-center">Actions</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        @forelse ($galleries as $key => $gallery)
            <tr class="border-b border-gray-200 hover:bg-red-50">

                <td class="py-3 px-6">
                    {{ $galleries->firstItem() + $key }}
                </td>

                <td class="py-3 px-6 text-center">
                    <img src="{{ $gallery->image_url }}"
                         alt="{{ $gallery->title }}"
                         class="h-12 w-12 rounded object-cover mx-auto shadow"/>
                </td>

                <td class="py-3 px-6 font-semibold">
                    {{ $gallery->title }}
                </td>

                <td class="py-3 px-6">
                    {{ \Illuminate\Support\Str::limit($gallery->description, 60) }}
                </td>

                <td class="py-3 px-6 text-center whitespace-nowrap">

                    <!-- VIEW -->
                    <a href="{{ route('admin.tables.gallery.show', $gallery) }}"
                       class="text-blue-600 hover:text-blue-800 mr-2"
                       title="View">
                        <i class="bi bi-eye-fill"></i>
                    </a>

                    <!-- EDIT -->
                    <a href="{{ route('admin.tables.gallery.edit', $gallery) }}"
                       class="text-yellow-600 hover:text-yellow-800 mr-2"
                       title="Edit">
                        <i class="bi bi-pencil-fill"></i>
                    </a>

                    <!-- DELETE -->
                    <form action="{{ route('admin.tables.gallery.destroy', $gallery) }}"
                          method="POST"
                          class="inline-block"
                          onsubmit="return confirm('Delete this gallery?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-red-600 hover:text-red-800"
                                title="Delete">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>

                </td>

            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-4 text-center text-gray-500">
                    No galleries found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    @if(method_exists($galleries, 'links'))
        <div class="mt-4">
            {{ $galleries->links() }}
        </div>
    @endif

</div>
@endsection
