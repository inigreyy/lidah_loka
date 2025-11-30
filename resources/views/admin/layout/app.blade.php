<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title', 'Dashboard - Lidah Loka')</title>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-red-900 font-sans antialiased">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-red-800 text-white shadow-lg flex flex-col overflow-y-auto z-30">
            <div class="flex items-center gap-4 px-6 py-4 border-b border-red-700 flex-shrink-0">
                <img src="{{ asset('images/lidah-loka.jpeg') }}" alt="Logo" class="w-12 h-12 rounded-md object-cover border-2 border-white" />
                <div class="text-lg font-bold select-none">Lidah Loka<br /><span class="text-red-300 text-sm font-normal">Admin Panel</span></div>
            </div>

            <nav class="flex flex-col flex-grow px-2 py-4 space-y-1">
                <a href="{{ route('admin.layout.app') }}" class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-white hover:text-red-800 focus:bg-white focus:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 font-semibold {{ request()->routeIs('admin.layout.app') ? 'bg-white text-red-900' : 'text-red-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M3 13h2v-2H3v2zm0-4h2V7H3v2zm0 8h2v-2H3v2zm4 0h14v-2H7v2zm0-4h14v-2H7v2zm0-6v2h14V7H7z"/></svg>
                    <span>Dashboard</span>
                </a>

                <div x-data="{ open: false }" class="space-y-1">
                    <button @click="open = !open" type="button"
                        class="flex items-center justify-between w-full px-4 py-3 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 font-semibold text-red-200"
                        aria-expanded="false" :aria-expanded="open.toString()">
                        <span class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 4v16m8-8H4"/></svg>
                            Konten Website
                        </span>
                        <svg :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transform transition-transform duration-200"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <div x-show="open" class="flex flex-col pl-12 space-y-1 mt-2" x-cloak>
                        <a href="{{ route('admin.tables.menu.index') }}" class="px-4 py-2 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 text-red-200">Menu</a>
                        <a href="{{ route('admin.tables.testimonials.index') }}" class="px-4 py-2 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 text-red-200">Testimonials</a>
                        <a href="{{ route('admin.tables.gallery.index') }}" class="px-4 py-2 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 text-red-200">Gallery</a>
                        <a href="{{ route('admin.tables.blog.index') }}" class="px-4 py-2 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 text-red-200">Blog</a>
                    </div>
                </div>

                <div x-data="{ open: false }" class="space-y-1">
                    <button @click="open = !open" type="button"
                        class="flex items-center justify-between w-full px-4 py-3 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 font-semibold {{ request()->routeIs('admin.tables.kasir.*') ? 'bg-white text-red-900' : 'text-red-200' }}"
                        aria-expanded="false" :aria-expanded="open.toString()">
                        <span class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 4v16m8-8H4"/></svg>
                            Manajemen Kasir
                        </span>
                        <svg :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transform transition-transform duration-200"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <div x-show="open" class="flex flex-col pl-12 space-y-1 mt-2" x-cloak>
                        <a href="{{ route('admin.tables.kasir.index') }}" class="px-4 py-2 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 {{ request()->routeIs('admin.tables.kasir.index') ? 'bg-white text-red-900' : 'text-red-200' }}">Kasir</a>
                        <a href="{{ route('admin.tables.kasir.report') }}" class="px-4 py-2 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 {{ request()->routeIs('admin.tables.kasir.report') ? 'bg-white text-red-900' : 'text-red-200' }}">Laporan</a>
                    </div>
                </div>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-white hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 text-red-200 font-semibold select-none cursor-not-allowed opacity-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18v-4h4v4h-4z"/></svg>
                    Pengaturan
                </a>
            </nav>

            <div class="p-4 mt-auto mb-4">
                <a href="{{ url('/') }}" class="block text-center bg-white text-red-700 px-4 py-3 rounded-md font-semibold hover:bg-red-100 transition">Lihat Website</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-2 w-full px-4 py-3 border border-white rounded-md text-white hover:bg-red-800 hover:border-red-800 font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-8 bg-white min-h-screen overflow-auto">
            <header class="mb-6 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-red-900 @yield('title_color', '')">@yield('title', 'Dashboard')</h1>
                <div class="text-red-700">Selamat datang, <span class="font-semibold">{{ Auth::user()->name }}</span></div>
            </header>

            <section>
                @yield('content')
            </section>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.11.1/dist/cdn.min.js" defer></script>
</body>
</html>
