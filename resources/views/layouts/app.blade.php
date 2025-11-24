<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Abu Naam')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-red-700 shadow-md">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-20">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('storage/logolidah.png') }}" alt="Logo Lidah Loka" class="h-14 w-14 object-contain" />
                <span class="font-bold text-xl text-red-700">Abu Naam</span>
            </a>

            <!-- Desktop Menu -->
            <ul class="hidden md:flex gap-8 font-semibold text-gray-700">
                <li><a href="/" class="hover:text-red-600 transition">Home</a></li>
                <li><a href="{{ url('/menu') }}" class="hover:text-red-600 transition">Menu</a></li>
                <li><a href="{{ url('/profile') }}" class="hover:text-red-600 transition">Profil Kami</a></li>
                <li><a href="{{ url('/kemitraan') }}" class="hover:text-red-600 transition">Kemitraan</a></li>
                <li><a href="{{ url('/blog') }}" class="hover:text-red-600 transition">Blog</a></li>
                <li><a href="{{ url('/kontak') }}" class="hover:text-red-600 transition">Kontak</a></li>
            </ul>

            <!-- CTA -->
            <a href="https://wa.me/628158764271?text=Halo%20AbuNaam!%20Saya%20ingin%20melakukan%20pemesanan."
               target="_blank"
               class="hidden md:inline-block bg-red-700 text-white px-5 py-2 rounded-full font-semibold hover:bg-red-800 transition"
               rel="noopener noreferrer">
                Order Sekarang
            </a>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" class="md:hidden focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-red-700">
            <ul class="flex flex-col p-4 gap-4 font-semibold text-gray-700">
                <li><a href="/" class="hover:text-red-600 transition">Home</a></li>
                <li><a href="{{ url('/menu') }}" class="hover:text-red-600 transition">Menu</a></li>
                <li><a href="{{ url('/profile') }}" class="hover:text-red-600 transition">Profil Kami</a></li>
                <li><a href="{{ url('/kemitraan') }}" class="hover:text-red-600 transition">Kemitraan</a></li>
                <li><a href="{{ url('/blog') }}" class="hover:text-red-600 transition">Blog</a></li>
                <li><a href="{{ url('/kontak') }}" class="hover:text-red-600 transition">Kontak</a></li>
                <li>
                    <a href="https://wa.me/628158764271?text=Halo%20AbuNaam!%20Saya%20ingin%20melakukan%20pemesanan."
                       target="_blank"
                       class="bg-red-700 text-white px-5 py-2 rounded-full font-semibold hover:bg-red-800 transition block text-center"
                       rel="noopener noreferrer">
                       Order Sekarang
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- SPACER -->
    <div class="h-20"></div>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8 space-y-16">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-red-700 text-white mt-20">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <img src="{{ asset('storage/logolidah.png') }}" alt="Logo" class="h-16 mb-3" />
                <p class="text-sm font-semibold">Hidangan khas Timur Tengah dengan bahan berkualitas premium.</p>
            </div>
            <div>
                <h3 class="font-bold text-white mb-3">Links</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-gray-300">About Us</a></li>
                    <li><a href="#" class="hover:text-gray-300">Contact Us</a></li>
                    <li><a href="#" class="hover:text-gray-300">Terms & Conditions</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold text-white mb-3">Follow Us</h3>
                <ul class="space-y-2">
                    <li>Instagram: <b>@abunaam.id</b></li>
                    <li>Tiktok: <b>@abunaam.id</b></li>
                    <li>WhatsApp: <b>0811-2346-377</b></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold text-white mb-3">Our Location</h3>
                <iframe src="https://maps.google.com/maps?q=Jakarta&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        class="w-full h-32 rounded-lg border border-red-900"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        <div class="text-center py-4 text-red-200 text-sm border-t border-red-900">
            © 2025 Abu Naam — All rights reserved.
        </div>
    </footer>

    <!-- Mobile Menu Script -->
    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => { menu.classList.toggle('hidden'); });
    </script>

</body>
</html>
