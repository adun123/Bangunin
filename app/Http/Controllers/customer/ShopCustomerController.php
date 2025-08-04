<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;

use Illuminate\Support\Facades\Auth;
use App\Models\Product; 
use App\Models\Transaction;
use App\Models\TransactionItem;

class ShopCustomerController extends Controller
{
    //
  public function index()
    {
        $products = Product::all(); // Ambil semua produk

        return view('customer.shop.shop', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id); // Ambil detail produk
        return view('customer.shop.detail-barang', compact('product'));
    }

    public function addToCart(Request $request, $id)
{
    $request->validate([
        'quantity' => 'required|integer|min:1',
    ]);

    $user = Auth::user();

    // 1. Cek apakah user sudah punya cart
    $cart = Cart::firstOrCreate(['user_id' => $user->id]);

    // 2. Cek apakah product sudah ada di cart_items
    $cartItem = CartItem::where('cart_id', $cart->id)
        ->where('product_id', $id)
        ->first();

    if ($cartItem) {
        // 3. Jika sudah ada, update quantity
        $cartItem->quantity += $request->quantity;
        $cartItem->save();
    } else {
        // 4. Jika belum, insert item baru
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $id,
            'quantity' => $request->quantity,
        ]);
    }

    return redirect()->route('customer.shop.cart')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
}

    public function cart()
    {
    $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();

        return view('customer.shop.keranjang-penyedia', [
            'cart' => $cart
        ]);
    }

    public function removeItem($itemId)
        {
            $item = CartItem::findOrFail($itemId);
            $item->delete();

            return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
        }



    public function updateQuantity(Request $request, $itemId)
        {
            $item = CartItem::findOrFail($itemId);

            if ($request->action === 'increase') {
                $item->quantity += 1;
            } elseif ($request->action === 'decrease' && $item->quantity > 1) {
                $item->quantity -= 1;
            }

            $item->save();

            return redirect()->back()->with('success', 'Jumlah produk diperbarui.');
        }

    public function checkout()
        {
            $user = Auth::user();
            $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

            return view('customer.shop.checkout-customer', [
                'cart' => $cart
            ]);
        }


       public function processCheckout(Request $request)
{
    $request->validate([
        'shipping_address' => 'required|string',
        'shipping_method' => 'required|string',
        'payment_method' => 'required|string',
    ]);

    $user = Auth::user();

    $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

    if (!$cart || $cart->items->isEmpty()) {
        return redirect()->back()->with('error', 'Keranjang kamu kosong.');
    }

    // Hitung total
    $total = $cart->items->sum(fn($item) => $item->product->price * $item->quantity);

    // Simpan transaksi
    $transaction = Transaction::create([
        'user_id' => $user->id,
        'shipping_address' => $request->shipping_address,
        'shipping_method' => $request->shipping_method,
        'payment_method' => $request->payment_method,
        'total_price' => $total,
        'status' => 'pending',
    ]);

    // Simpan item transaksi
    foreach ($cart->items as $item) {
        TransactionItem::create([
            'transaction_id' => $transaction->id,
            'product_id' => $item->product->id,
            'quantity' => $item->quantity,
            'price' => $item->product->price,
        ]);
    }

    // Hapus isi keranjang
    $cart->items()->delete();

    return view('customer.shop.checkout-succes', [
        'transaction' => $transaction
    ]);
}
}
