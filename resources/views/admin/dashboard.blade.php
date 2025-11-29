@extends('admin.layout.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow p-6 border border-red-300">
        <h2 class="text-xl font-semibold text-red-700 mb-4">Menu Items</h2>
        <p class="text-red-800">Manage your website's menu items here.</p>
        <a href="{{ route('admin.tables.menu.index') }}" class="inline-block mt-4 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded">Go to Menu</a>
    </div>
    <div class="bg-white rounded-lg shadow p-6 border border-red-300">
        <h2 class="text-xl font-semibold text-red-700 mb-4">Testimonials</h2>
        <p class="text-red-800">View and manage testimonials from your customers.</p>
        <a href="{{ route('admin.tables.testimonials.index') }}" class="inline-block mt-4 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded">Go to Testimonials</a>
    </div>
    <div class="bg-white rounded-lg shadow p-6 border border-red-300">
        <h2 class="text-xl font-semibold text-red-700 mb-4">Kasir</h2>
        <p class="text-red-800">View and manage testimonials from your customers.</p>
        <a href="{{ route('admin.tables.testimonials.index') }}" class="inline-block mt-4 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded">Go to Testimonials</a>
    </div>
    <div class="bg-white rounded-lg shadow p-6 border border-red-300">
        <h2 class="text-xl font-semibold text-red-700 mb-4">Other CMS Features</h2>
        <p class="text-red-800">Other admin features can be added here.</p>
    </div>
</div>
@endsection
