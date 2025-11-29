@extends('admin.layout.app')

@section('title', 'Kasir')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-2xl font-bold text-red-900">Kasir</h1>
        <div class="flex gap-3 w-full md:w-auto">
            <a href="{{ route('admin.tables.kasir.report') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                Laporan Penjualan
            </a>
            <a href="#" onclick="refreshCart()"
               class="bg-white border border-red-600 text-red-600 px-4 py-2 rounded-md hover:bg-red-50 transition">
               Refresh
            </a>
        </div>
    </div>

    {{-- SEARCH MENU --}}
    <div class="mb-6">
        <input type="text" name="search" id="searchBox"
               value="{{ request('search') }}"
               placeholder="Cari menu..."
               class="w-full md:w-1/3 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600">
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- MENU LIST --}}
        <div>
            <h2 class="text-xl font-semibold text-red-900 mb-3">Menu</h2>

            <div id="menuList" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-2 gap-4">
                @foreach($menus as $menu)
                <button onclick="addToCart({{ $menu->id }})"
                    class="bg-white border border-gray-200 rounded-lg p-3 shadow hover:shadow-lg transition text-left flex flex-col">
                    <img src="{{ asset('storage/' . $menu->image) }}"
                         class="w-full h-28 rounded object-cover mb-2">
                    
                    <h4 class="font-semibold text-gray-800">{{ $menu->name }}</h4>
                    <p class="text-xs text-gray-500 line-clamp-2">{{ $menu->description }}</p>
                    <p class="font-bold text-red-600 mt-2">Rp {{ number_format($menu->price) }}</p>
                </button>
                @endforeach
            </div>

            @if($menus->isEmpty())
            <p class="mt-4 text-gray-500">Tidak ada menu.</p>
            @endif
        </div>

        {{-- CART + PAYMENT SECTION (selalu tampil) --}}
        <div>
            <h2 class="text-xl font-semibold text-red-900 mb-3">Keranjang & Pembayaran</h2>

            <div id="cartContent">
                {{-- START INLINE CART PARTIAL (FULL) --}}
                @php
                    // fallback: in case controller didn't pass variables, initialize safely
                    $cart = $cart ?? session('cart', []);
                    $total = $total ?? array_sum(array_map(function($i){ return $i['subtotal']; }, $cart ?: []));
                @endphp

                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm mb-4">
                    <div id="cartItems" class="space-y-3">
                        @if(count($cart) > 0)
                            @foreach($cart as $id => $item)
                            <div class="flex justify-between items-center py-2 border-b last:border-b-0">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/' . ($item['image'] ?? 'no-image.png')) }}"
                                         class="w-14 h-14 object-cover rounded">
                                    <div>
                                        <p class="font-semibold">{{ $item['name'] }}</p>
                                        <p class="text-xs text-gray-500">Rp {{ number_format($item['price']) }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="flex items-center border rounded overflow-hidden">
                                        <button onclick="updateQty('{{ $id }}','minus')" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200">-</button>
                                        <div class="px-3 py-1 text-sm font-semibold">{{ $item['qty'] }}</div>
                                        <button onclick="updateQty('{{ $id }}','plus')" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200">+</button>
                                    </div>

                                    <div class="text-right">
                                        <div class="font-bold text-red-900">Rp {{ number_format($item['subtotal']) }}</div>

                                        <form method="POST" action="{{ route('admin.tables.kasir.removeItem', $id) }}" class="mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="removeItem('{{ $id }}')" class="text-xs text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="py-6 text-center text-gray-600">Keranjang masih kosong.</div>
                        @endif
                    </div>
                </div>

                {{-- PAYMENT BOX --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <div class="text-sm text-gray-600">Total</div>
                            <div class="text-2xl font-bold text-red-700">Rp <span id="displayTotal">{{ number_format($total) }}</span></div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Items: <span id="countItems">{{ count($cart) }}</span></div>
                        </div>
                    </div>

                    {{-- Hidden total value for script --}}
                    <input type="hidden" id="total" value="{{ $total }}">
                    
                    {{-- Nominal input --}}
                    <label class="block text-sm font-medium mb-2">Uang Pembeli</label>
                    <input type="number" id="bayar" min="0" oninput="hitungKembali()"
                           placeholder="Masukkan nominal atau gunakan tombol cepat"
                           class="w-full px-3 py-2 border rounded mb-3 focus:ring-2 focus:ring-red-600">

                    {{-- Quick cash buttons --}}
                    <div class="grid grid-cols-5 gap-2 mb-3">
                        <button type="button" onclick="quickAdd(10000)" class="py-2 rounded bg-gray-100 hover:bg-gray-200 text-sm font-semibold">10K</button>
                        <button type="button" onclick="quickAdd(20000)" class="py-2 rounded bg-gray-100 hover:bg-gray-200 text-sm font-semibold">20K</button>
                        <button type="button" onclick="quickAdd(50000)" class="py-2 rounded bg-gray-100 hover:bg-gray-200 text-sm font-semibold">50K</button>
                        <button type="button" onclick="quickAdd(100000)" class="py-2 rounded bg-gray-100 hover:bg-gray-200 text-sm font-semibold">100K</button>
                        <button type="button" onclick="setUangPas()" class="py-2 rounded bg-red-600 hover:bg-red-700 text-white text-sm font-semibold">Uang Pas</button>
                    </div>

                    {{-- Kembalian --}}
                    <div class="mb-4">
                        <div class="text-sm text-gray-600">Kembalian</div>
                        <div class="text-xl font-bold text-blue-600">Rp <span id="kembali">0</span></div>
                    </div>

                    {{-- Action buttons --}}
                    <div class="flex gap-3">
                        <button type="button" onclick="openPayModal()"
                                class="flex-1 bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition font-bold">
                            Bayar Sekarang
                        </button>

                        <button type="button" onclick="clearCart()" class="px-4 py-2 bg-gray-100 rounded hover:bg-gray-200">
                            Bersihkan
                        </button>
                    </div>
                </div>

                {{-- END INLINE CART PARTIAL --}}
            </div>
        </div>

    </div>
</div>

{{-- PAY MODAL --}}
<div id="payModal" class="fixed inset-0 z-50 bg-black bg-opacity-50 hidden items-center justify-center px-4">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md transform transition-transform scale-95">
        <div class="p-5">
            <div class="flex justify-between items-start">
                <h3 class="text-xl font-bold text-red-700">Konfirmasi Pembayaran</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>

            <div class="mt-4 space-y-3">
                <div class="flex justify-between">
                    <div class="text-sm text-gray-600">Total</div>
                    <div class="font-semibold text-red-700">Rp <span id="modalTotal">0</span></div>
                </div>

                <div class="flex justify-between">
                    <div class="text-sm text-gray-600">Uang Pembeli</div>
                    <div class="font-semibold text-green-600">Rp <span id="modalBayar">0</span></div>
                </div>

                <div class="flex justify-between">
                    <div class="text-sm text-gray-600">Kembalian</div>
                    <div class="font-semibold text-blue-600">Rp <span id="modalKembali">0</span></div>
                </div>
            </div>

            <form id="checkoutForm" method="POST" action="{{ route('admin.tables.kasir.checkout') }}" class="mt-5">
                @csrf
                <input type="hidden" name="payment_amount" id="paymentAmountInput">
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Konfirmasi & Selesai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/* Utility: format number to currency (simple) */
function formatRupiah(num) {
    if (!num) return '0';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

/* SEARCH MENU LIVE */
document.getElementById('searchBox').addEventListener('keyup', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#menuList button').forEach(btn => {
        const name = btn.querySelector('h4').innerText.toLowerCase();
        btn.style.display = name.includes(q) ? '' : 'none';
    });
});

/* REFRESH CART (re-render via server partial if available) */
function refreshCart() {
    fetch("{{ route('admin.tables.kasir.cartData') }}")
        .then(res => {
            if (!res.ok) throw new Error('No cart endpoint');
            return res.text();
        })
        .then(html => {
            document.getElementById('cartContent').innerHTML = html;
            bindAfterRefresh();
        })
        .catch(() => {
            // fallback: simply reload page if cartData not available
            location.reload();
        });
}

/* Ensure UI bindings after HTML replace */
function bindAfterRefresh() {
    // update displayTotal, countItems if server returned data attributes
    const totalEl = document.getElementById('total');
    const displayTotal = document.getElementById('displayTotal');
    if (totalEl && displayTotal) {
        displayTotal.innerText = formatRupiah(parseInt(totalEl.value || 0));
    }
    const bayarEl = document.getElementById('bayar');
    if (bayarEl) bayarEl.addEventListener('input', hitungKembali);
    hitungKembali();
}

/* ADD ITEM AJAX */
function addToCart(menu_id) {
    fetch("{{ route('admin.tables.kasir.addToCart') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ menu_id })
    }).then(() => refreshCart());
}

/* UPDATE QTY (plus/minus) */
function updateQty(id, type) {
    fetch(`/admin/kasir/update/${id}/${type}`, {
        method: "PUT",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    }).then(() => refreshCart());
}

/* REMOVE ITEM */
function removeItem(id) {
    fetch(`/admin/kasir/remove/${id}`, {
        method: "DELETE",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    }).then(() => refreshCart());
}

/* CLEAR CART */
function clearCart() {
    if (!confirm('Bersihkan keranjang?')) return;
    fetch("/admin/tables/kasir/clear", {
        method: "POST",
        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
        body: JSON.stringify({})
    }).then(() => refreshCart()).catch(() => location.reload());
}

/* QUICK ADD CASH (adds to existing bayar) */
function quickAdd(amount) {
    let bayarEl = document.getElementById('bayar');
    let current = parseInt(bayarEl.value || 0);
    bayarEl.value = current + amount;
    hitungKembali();
}

/* UANG PAS: set bayar exactly to total (exact change) */
function setUangPas() {
    let total = parseInt(document.getElementById('total').value || 0);
    let bayarEl = document.getElementById('bayar');
    bayarEl.value = total;
    hitungKembali();
}

/* HITUNG KEMBALIAN OTOMATIS */
function hitungKembali() {
    let total = parseInt(document.getElementById('total').value || 0) || 0;
    let bayar = parseInt(document.getElementById('bayar').value || 0) || 0;
    let kembali = bayar - total;
    document.getElementById('kembali').innerText = formatRupiah(kembali > 0 ? kembali : 0);

    // update displayTotal also in case total changed by server
    let displayTotal = document.getElementById('displayTotal');
    if (displayTotal) displayTotal.innerText = formatRupiah(total);

    // update modal fields if modal is open
    document.getElementById('modalTotal').innerText = formatRupiah(total);
    document.getElementById('modalBayar').innerText = formatRupiah(bayar);
    document.getElementById('modalKembali').innerText = formatRupiah(kembali > 0 ? kembali : 0);
}

/* OPEN PAYMENT MODAL */
function openPayModal() {
    let total = parseInt(document.getElementById('total').value || 0);
    let bayar = parseInt(document.getElementById('bayar').value || 0);

    if (total <= 0) {
        return alert('Keranjang kosong. Tambahkan item dulu.');
    }

    if (bayar < total) {
        return alert('Uang tidak cukup. Masukkan nominal pembayaran.');
    }

    document.getElementById('modalTotal').innerText = formatRupiah(total);
    document.getElementById('modalBayar').innerText = formatRupiah(bayar);
    document.getElementById('modalKembali').innerText = formatRupiah(bayar - total);
    document.getElementById('paymentAmountInput').value = bayar;

    const modal = document.getElementById('payModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

/* CLOSE MODAL */
function closeModal() {
    const modal = document.getElementById('payModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

/* Initialize bindings */
document.addEventListener('DOMContentLoaded', function() {
    bindAfterRefresh();
});
</script>

@endsection
