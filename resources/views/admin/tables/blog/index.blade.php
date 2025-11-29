@extends('admin.layout.app')

@section('title', 'Blogs List')

@section('content')
<div class="overflow-x-auto bg-white rounded shadow p-4 mb-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-red-900">Blogs List</h2>
        <a href="{{ route('admin.tables.blog.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            Add New Blog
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
                <th class="py-3 px-6 text-left">Content</th>
                <th class="py-3 px-6 text-center">Actions</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        @forelse ($blogs as $key => $blog)
            <tr class="border-b border-gray-200 hover:bg-red-50 transition">

                {{-- Number --}}
                <td class="py-3 px-6">
                    {{ $blogs->firstItem() + $key }}
                </td>

                {{-- Image --}}
                <td class="py-3 px-6 text-center">
                    <img src="{{ $blog->image_url }}"
                         alt="{{ $blog->title }}"
                         class="h-12 w-12 rounded object-cover mx-auto shadow" />
                </td>

                {{-- Title --}}
                <td class="py-3 px-6 font-semibold">
                    {{ $blog->title }}
                </td>

                {{-- Content limited text --}}
                <td class="py-3 px-6">
                    {{ Str::limit($blog->content, 60) }}
                </td>

                {{-- Actions --}}
                <td class="py-3 px-6 text-center whitespace-nowrap">

                    {{-- Show --}}
                    <a href="{{ route('admin.tables.blog.show', $blog) }}"
                        class="text-blue-600 hover:text-blue-800 mr-2"
                        title="View">
                        <i class="bi bi-eye-fill text-lg"></i>
                    </a>

                    {{-- Edit --}}
                    <a href="{{ route('admin.tables.blog.edit', $blog) }}"
                        class="text-yellow-600 hover:text-yellow-800 mr-2"
                        title="Edit">
                        <i class="bi bi-pencil-fill text-lg"></i>
                    </a>

                    {{-- Delete --}}
                    <form action="{{ route('admin.tables.blog.destroy', $blog) }}"
                          method="POST"
                          class="inline-block"
                          onsubmit="return confirm('Delete this blog?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-red-600 hover:text-red-800"
                                title="Delete">
                            <i class="bi bi-trash-fill text-lg"></i>
                        </button>
                    </form>

                </td>

            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-4 text-center text-gray-500">
                    No blogs found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if(method_exists($blogs, 'links'))
        <div class="mt-4">
            {{ $blogs->links() }}
        </div>
    @endif

</div>
@endsection
