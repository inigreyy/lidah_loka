<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $menus = Menu::when($search, function ($q) use ($search) {
            $q->where('name', 'LIKE', "%$search%");
        })->get();

        $cart = session()->get('cart', []);
        $total = array_sum(array_column($cart, 'subtotal'));

        return view('admin.tables.kasir.index', compact('menus', 'cart', 'total', 'search'));
    }

    public function addToCart(Request $request)
    {
        $menu = Menu::findOrFail($request->menu_id);
        $qty = $request->qty ?? 1;
        $qty = max(1, (int)$qty);

        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['qty'] += $qty;
        } else {
            $cart[$menu->id] = [
                'name' => $menu->name,
                'price' => $menu->price,
                'qty' => $qty,
                'image' => $menu->image,
                'description' => $menu->description,
            ];
        }

        $cart[$menu->id]['subtotal'] = $cart[$menu->id]['price'] * $cart[$menu->id]['qty'];
        session()->put('cart', $cart);

        return back()->with('success', 'Item ditambahkan!');
    }

    public function removeItem($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);
        return back();
    }

    public function clearCart()
    {
        session()->forget('cart');
        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (!$cart) {
            return back()->with('error', 'Keranjang kosong!');
        }

        $total = array_sum(array_column($cart, 'subtotal'));
        $payment = (int)$request->payment_amount;
        $change = $payment - $total;

        if ($change < 0) {
            return back()->with('error', 'Pembayaran kurang!');
        }

        $transaction = Transaction::create([
            'total' => $total,
            'payment' => $payment,
            'change' => $change,
        ]);

        foreach ($cart as $id => $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'menu_id' => $id, // 👈 sudah benar
                'qty' => $item['qty'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        session()->forget('cart');

        return back()->with('success', 'Transaksi berhasil! Kembalian: Rp ' . number_format($change));
    }

    public function updateQty(Request $request, $id, $type)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($type === 'plus') {
                $cart[$id]['qty']++;
            } elseif ($type === 'minus' && $cart[$id]['qty'] > 1) {
                $cart[$id]['qty']--;
            }
            $cart[$id]['subtotal'] = $cart[$id]['price'] * $cart[$id]['qty'];
            session()->put('cart', $cart);
        }

        return response()->json(['success' => true]);
    }

    public function cartData()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_column($cart, 'subtotal'));

        return view('admin.tables.kasir.partials.cart', compact('cart', 'total'));
    }

    public function salesReport()
    {
        $transactions = Transaction::with('items.menu')->latest()->get();
        $totalSales = $transactions->sum('total');
        $totalTransactions = $transactions->count();

        return view('admin.tables.kasir.report',
            compact('transactions', 'totalSales', 'totalTransactions')
        );
    }
}
