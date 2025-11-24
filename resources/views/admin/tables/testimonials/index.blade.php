@extends('admin.layout.app')

@section('title', 'Testimonials List')

@section('content')
<div class="overflow-x-auto bg-white rounded shadow p-4 mb-6">
{{-- Menghapus border-red-300 pada div luar untuk tampilan yang lebih bersih --}}

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-red-900">Testimonials List</h2>
        <a href="{{ route('admin.tables.testimonials.create') }}" 
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            Add New Testimonial
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 text-green-800 bg-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
        {{-- Menggunakan style header Menu List awal --}}
        <thead class="bg-red-700 text-white">
            <tr>
                {{-- Menghilangkan kelas border dari thead --}}
                <th class="py-3 px-6 text-left">No</th>
                <th class="py-3 px-6 text-center">Photo</th>
                <th class="py-3 px-6 text-left">Name</th>
                <th class="py-3 px-6 text-left">Message</th>
                <th class="py-3 px-6 text-center">Actions</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        @forelse ($testimonials as $key => $testimonial)
            {{-- Garis pemisah baris/row --}}
            <tr class="border-b border-gray-200 hover:bg-red-50">
                
                <td class="py-3 px-6">
                    {{ $testimonials->firstItem() + $key }}
                </td>

                <td class="py-3 px-6 text-center">
                    <img src="{{ $testimonial->photo ? asset('storage/' . $testimonial->photo) : asset('images/default-user.png') }}"
                         alt="{{ $testimonial->name }}"
                         class="h-12 w-12 rounded-full object-cover mx-auto shadow"/>
                </td>

                <td class="py-3 px-6 font-semibold">
                    {{ $testimonial->name }}
                </td>

                <td class="py-3 px-6">
                    {{ Str::limit($testimonial->message, 60) }}
                </td>

                <td class="py-3 px-6 text-center whitespace-nowrap">

                    <a href="{{ route('admin.tables.testimonials.show', $testimonial) }}"
                       class="text-blue-600 hover:text-blue-800 mr-2" title="View">
                        <i class="bi bi-eye-fill"></i>
                    </a>

                    <a href="{{ route('admin.tables.testimonials.edit', $testimonial) }}"
                       class="text-yellow-600 hover:text-yellow-800 mr-2" title="Edit">
                        <i class="bi bi-pencil-fill"></i>
                    </a>

                    <form action="{{ route('admin.tables.testimonials.destroy', $testimonial) }}"
                          method="POST" 
                          class="inline-block"
                          onsubmit="return confirm('Delete this testimonial?');">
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
                    No testimonials found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{-- Tampilkan link pagination jika tersedia --}}
    @if(method_exists($testimonials, 'links'))
        <div class="mt-4">
            {{ $testimonials->links() }}
        </div>
    @endif

</div>
@endsection