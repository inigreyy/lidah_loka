@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- HERO SECTION --}}
<div class="relative w-full bg-red-700 py-20 overflow-hidden"
     style="background-image: url('/pattern-red.png'); background-size: cover; background-position: center;">

    <div class="text-center">
        <h1 class="text-6xl font-extrabold text-yellow-300 drop-shadow-lg tracking-wide"
            style="font-family: 'Bebas Neue', sans-serif;">
            LIDAH LOKA
        </h1>
    </div>

</div>

{{-- CONTACT SECTION --}}
<div class="max-w-7xl mx-auto px-6 py-14">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        {{-- CONTACT INFO --}}
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">

            <h3 class="text-xs font-semibold text-yellow-600 uppercase mb-2">Hubungi Kami</h3>
            <p class="font-bold text-red-700 text-xl mb-4">Lidah Loka</p>
            <p class="text-gray-600 text-sm mb-6">
                Jika Anda mempunyai pertanyaan atau ingin memesan menu kami, silakan hubungi kami.
            </p>

            <div class="flex items-center gap-3 mb-5">
                <div class="bg-red-600 text-white w-10 h-10 flex items-center justify-center rounded-lg">📞</div>
                <p class="text-gray-700 text-sm">08158764271</p>
            </div>

            <div class="flex items-center gap-3 mb-5">
                <div class="bg-red-600 text-white w-10 h-10 flex items-center justify-center rounded-lg">📍</div>
                <p class="text-gray-700 text-sm">Jl. Veteran 2, Teluk Pinag - Bogor.</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="bg-red-600 text-white w-10 h-10 flex items-center justify-center rounded-lg">✉️</div>
                <p class="text-gray-700 text-sm">lidahloka12@gmail.com</p>
            </div>

        </div>

        {{-- CONTACT FORM --}}
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">

            <h3 class="text-sm font-semibold text-gray-800 mb-5">
                Tinggalkan pesan atau pilih menu yang ingin kamu pesan
            </h3>

            <form id="contactForm" class="space-y-4">

                <input type="text" id="name" placeholder="Nama"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>

                <input type="email" id="email" placeholder="E-mail"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>

                <input type="text" id="phone" placeholder="Nomor HP"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>

                <textarea id="message" rows="4" placeholder="Pesan Tambahan (Opsional)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea>

                {{-- BUTTON OPEN MENU POPUP --}}
                <button type="button"
                    onclick="openMenuPopup()"
                    class="bg-yellow-400 text-red-900 font-bold w-full py-2 rounded-md hover:bg-yellow-500 transition">
                    Pilih Menu Pesanan 🍽️
                </button>

                <button type="button" onclick="sendToWhatsApp()"
                    class="bg-red-600 text-white w-full py-2 rounded-md font-semibold text-sm hover:bg-red-700 transition">
                    Kirim pesan via WhatsApp
                </button>

            </form>

        </div>

    </div>
</div>

{{-- MENU POPUP --}}
<div id="menuPopup"
     class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg p-6 rounded-xl shadow-lg animate-fadeIn">

        <h2 class="text-xl font-bold text-red-700 mb-4">Pilih Menu</h2>

        <div class="space-y-3 max-h-80 overflow-y-auto">

            @foreach($menus as $menu)
            <div class="flex justify-between items-center border-b pb-2">

                <div>
                    <p class="font-semibold text-gray-700">{{ $menu->name }}</p>
                    <span class="text-sm text-gray-500">Rp {{ number_format($menu->price) }}</span>
                </div>

                <input type="number" min="0" value="0"
                    class="menuQty border px-2 py-1 w-16 rounded-md text-sm"
                    data-name="{{ $menu->name }}"
                    data-price="{{ $menu->price }}">
            </div>
            @endforeach

        </div>

        <div class="flex justify-end gap-3 mt-5">
            <button onclick="closeMenuPopup()"
                class="px-4 py-2 bg-gray-300 rounded-md hover:bg-gray-400">
                Batal
            </button>
            <button onclick="saveMenuSelection()"
                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                Simpan
            </button>
        </div>

    </div>
</div>

{{-- FOOTER DECOR --}}
<div class="w-full h-20 bg-yellow-400"
     style="background-image: url('/pattern-yellow.png'); background-size: cover;">
</div>

@endsection
<script>
let selectedMenus = [];

function openMenuPopup() {
    document.getElementById('menuPopup').classList.remove('hidden');
    document.getElementById('menuPopup').classList.add('flex');
}

function closeMenuPopup() {
    document.getElementById('menuPopup').classList.add('hidden');
}

function saveMenuSelection() {
    selectedMenus = [];
    document.querySelectorAll('.menuQty').forEach(input => {
        let qty = Number(input.value);
        if (qty > 0) {
            selectedMenus.push({
                name: input.dataset.name,
                price: parseInt(input.dataset.price),
                qty: qty
            });
        }
    });

    closeMenuPopup();
}

function sendToWhatsApp() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const msg = document.getElementById('message').value || "-";

    if (!name || !email || !phone) {
        alert("Harap isi semua field yang wajib (Nama, Email, Nomor HP)!");
        return;
    }

    let finalText;

    if (selectedMenus.length > 0) {
        // Hitung Total Pesanan
        let total = 0;
        let menuText = selectedMenus.map(m => {
            let subtotal = m.qty * m.price;
            total += subtotal;
            return `• ${m.name} (${m.qty}x) = Rp ${subtotal.toLocaleString('id-ID')}`;
        }).join('%0A');

        finalText =
`*PESANAN BARU — WEBSITE LIDAH LOKA*
*Nama:* ${name}
*Email:* ${email}
*Nomor HP:* ${phone}
-------------------------
*Detail Pesanan:*${menuText}
-------------------------
*TOTAL:* Rp ${total.toLocaleString('id-ID')}
*Catatan:* ${msg}
Terima kasih 🙏`;
    } else {
        finalText =
`*PESAN BARU — WEBSITE LIDAH LOKA*
*Nama:* ${name}
*Email:* ${email}
*Nomor HP:* ${phone}
*Pesan:* ${msg}
+
Terima kasih 🙏`;
    }

    const whatsappUrl = `whatsapp://send?phone=6289502669582&text=${encodeURIComponent(finalText)}`;
    const waMeUrl = `https://wa.me/6289502669582?text=${encodeURIComponent(finalText)}`;

    // Try to open WhatsApp app first
    window.location.href = whatsappUrl;

    // Fallback to wa.me if app doesn't open (for desktop or if app not installed)
    setTimeout(() => {
        window.location.href = waMeUrl;
    }, 1000);
}
</script>



<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn { animation: fadeIn .25s ease-out; }
</style>
