<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $carts->sum(fn($cart) => $cart->product->price * $cart->quantity);
        return view('cart', compact('carts', 'total'));
    }

    public function get()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $carts->sum(fn($cart) => $cart->product->price * $cart->quantity);
        return response()->json(['carts' => $carts, 'total' => $total]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cart) {
            $cart->increment('quantity', $request->quantity);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json(['message' => 'Produk ditambahkan ke keranjang']);
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1',
        ]);

        Cart::where('id', $request->cart_id)
            ->where('user_id', Auth::id())
            ->update(['quantity' => $request->quantity]);

        return response()->json(['message' => 'Keranjang diperbarui']);
    }

    public function remove(Request $request)
    {
        Cart::where('id', $request->cart_id)
            ->where('user_id', Auth::id())
            ->delete();

        return response()->json(['message' => 'Produk dihapus dari keranjang']);
    }

    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        return response()->json(['message' => 'Keranjang dikosongkan']);
    }

    public function checkout()
    {
        return redirect()->route('checkout.index');
    }

    public function checkoutPage()
    {
        return redirect()->route('checkout.index');
    }
}
