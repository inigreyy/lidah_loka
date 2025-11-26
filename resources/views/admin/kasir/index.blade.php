@extends('admin.layout.app')

@section('content')
<h2 class="text-xl font-bold mb-4">Kasir</h2>

<form action="{{ route('kasir.add') }}" method="POST" class="flex gap-3 mb-4">
    @csrf
    <select name="product_id" required class="border p-2">
        <option value="">-- Pilih Barang --</option>
        @foreach($products as $p)
            <option value="{{ $p->id }}">{{ $p->name }} - Rp {{ $p->price }}</option>
        @endforeach
    </select>

    <input type="number" name="qty" min="1" required class="border p-2" placeholder="Qty">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</button>
</form>

<table class="w-full border mb-4">
    <tr class="bg-gray-200">
        <th>Barang</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th>Aksi</th>
    </tr>
    @forelse($cart as $id => $item)
    <tr class="border">
        <td>{{ $item['name'] }}</td>
        <td>{{ $item['qty'] }}</td>
        <td>Rp {{ number_format($item['price']) }}</td>
        <td>Rp {{ number_format($item['subtotal']) }}</td>
        <td>
            <form action="{{ route('kasir.remove', $id) }}" method="POST">
                @csrf @method('DELETE')
                <button class="bg-red-600 text-white px-2 py-1 rounded">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="5" class="text-center">Keranjang kosong</td></tr>
    @endforelse
</table>

<h3 class="text-lg font-bold mb-4">Total: Rp {{ number_format($total) }}</h3>

@if($total > 0)
<form action="{{ route('kasir.checkout') }}" method="POST">
    @csrf
    <button class="bg-green-600 text-white px-4 py-2 rounded">Checkout</button>
</form>
@endif

@endsection
