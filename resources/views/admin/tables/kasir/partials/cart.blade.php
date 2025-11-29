@if($cart && count($cart) > 0)
    @foreach($cart as $id => $item)
    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg mb-2">
        <div class="flex-1">
            <h4 class="font-semibold text-gray-800">{{ $item['name'] }}</h4>
            <p class="text-sm text-gray-600">Rp {{ number_format($item['price']) }} x {{ $item['qty'] }}</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="updateQty({{ $id }}, 'minus')" class="bg-red-500 text-white px-2 py-1 rounded">-</button>
            <span class="px-2">{{ $item['qty'] }}</span>
            <button onclick="updateQty({{ $id }}, 'plus')" class="bg-green-500 text-white px-2 py-1 rounded">+</button>
        </div>
        <div class="text-right ml-2">
            <p class="font-bold text-red-600">Rp {{ number_format($item['subtotal']) }}</p>
        </div>
    </div>
    @endforeach

    <hr class="my-4">

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Total</label>
        <input type="text" id="total" value="{{ $total }}" readonly
               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Bayar</label>
        <input type="number" id="bayar" placeholder="Masukkan jumlah bayar"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600"
               oninput="hitungKembali()">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Kembalian</label>
        <input type="text" id="kembali" value="0" readonly
               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
    </div>

    <div class="grid grid-cols-2 gap-2 mb-4">
        <button onclick="insertNominal(10000)" class="bg-blue-500 text-white py-2 rounded">+10k</button>
        <button onclick="insertNominal(20000)" class="bg-blue-500 text-white py-2 rounded">+20k</button>
        <button onclick="insertNominal(50000)" class="bg-blue-500 text-white py-2 rounded">+50k</button>
        <button onclick="insertNominal(100000)" class="bg-blue-500 text-white py-2 rounded">+100k</button>
    </div>

    <button onclick="openPayModal()"
            class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition">
        Bayar
    </button>
@else
    <div class="text-center py-8 text-gray-500">
        <p>Keranjang kosong</p>
        <p class="text-sm">Tambahkan menu untuk memulai</p>
    </div>
@endif
