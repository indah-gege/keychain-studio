<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();
        $total = $carts->sum(fn ($c) => $c->product->price * $c->quantity);

        return view('user.cart.index', compact('carts', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $cart = Cart::where('user_id', auth()->id())
                    ->where('product_id', $product->id)
                    ->first();

        if ($cart) {
            $newQty = $cart->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
            $cart->update(['quantity' => $newQty]);
        } else {
            if ($request->quantity > $product->stock) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $product->id,
                'quantity'   => $request->quantity,
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);

        $request->validate(['quantity' => 'required|integer|min:1']);

        if ($request->quantity > $cart->product->stock) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);

        $cart->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkoutForm()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $total = $carts->sum(fn ($c) => $c->product->price * $c->quantity);

        return view('user.cart.checkout', compact('carts', 'total'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string',
            'payment_method'   => 'required|in:transfer,cod',
            'payment_proof'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes'            => 'nullable|string',
        ]);

        $carts = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $total = $carts->sum(fn ($c) => $c->product->price * $c->quantity);

        $data = [
            'user_id'          => auth()->id(),
            'customer_name'    => $request->customer_name,
            'customer_phone'   => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'notes'            => $request->notes,
            'payment_method'   => $request->payment_method,
            'total_price'      => $total,
        ];

        if ($request->hasFile('payment_proof')) {
            $data['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $order = Order::create($data);

        foreach ($carts as $cart) {
            $order->items()->create([
                'product_id'   => $cart->product_id,
                'product_name' => $cart->product->name,
                'price'        => $cart->product->price,
                'quantity'     => $cart->quantity,
                'subtotal'     => $cart->product->price * $cart->quantity,
            ]);
            $cart->product->decrement('stock', $cart->quantity);
        }

        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat! No. pesanan: ' . $order->order_number);
    }
}