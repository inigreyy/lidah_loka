<?php

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Routing\Controller;

class KasirController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $cart = session()->get('cart', []);
        $total = array_sum(array_column($cart, 'subtotal'));

        return view('admin.kasir.index', compact('products', 'cart', 'total'));
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $qty = $request->qty;

        $cart = session()->get('cart', []);
        $cart[$product->id] = [
            'name' => $product->name,
            'price' => $product->price,
            'qty' => $qty,
            'subtotal' => $product->price * $qty,
        ];
        session()->put('cart', $cart);

        return back();
    }

    public function removeItem($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back();
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_column($cart, 'subtotal'));

        $transaction = Transaction::create(['total' => $total]);

        foreach ($cart as $id => $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $id,
                'qty' => $item['qty'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        session()->forget('cart');
        return back()->with('success', 'Transaksi Berhasil!');
    }
}

