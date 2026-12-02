<?php

namespace App\Http\Controllers;

use App\Models\CartModel;
use App\Models\CartItemModel;
use App\Models\ProductModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = CartModel::with('items.product')
            ->where('session_id', session()->getId())
            ->first();

        return view('customer.frontend.checkout', compact('cart'));
    }

    // Ambil atau buat cart berdasarkan session
    private function getCart()
    {
        $sessionId = Session::getId();
        return CartModel::firstOrCreate(['session_id' => $sessionId]);
    }

    // Tambah produk ke cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = ProductModel::findOrFail($request->product_id);
        $cart = $this->getCart();

        $item = $cart->items()->where([
            'product_id' => $request->product_id,
        ])->first();

        $requestedTotal = ($item?->quantity ?? 0) + (int) $request->quantity;
        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok produk "' . $product->name . '" sedang habis.');
        }
        if ($requestedTotal > $product->stock) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia (' . $product->stock . ' unit) untuk "' . $product->name . '".');
        }

        if ($item) {
            $item->increment('quantity', $request->quantity);
        } else {
            $cart->items()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Tampilkan isi cart (untuk modal atau halaman khusus)
    public function view()
    {
        $cart = $this->getCart()->load('items.product');

        return view('customer.cart.view', compact('cart')); // buat view ini nanti
    }

    // Hapus item
    public function remove($id)
    {
        CartItemModel::where('id', $id)->delete();
        return back();
    }

    // Update quantity
    public function updateQuantity(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item = CartItemModel::findOrFail($id);
        $item->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Quantity updated');
    }

    // hapus item di cart
    public function destroy($id)
    {
        $item = CartItemModel::findOrFail($id);

        // Optional: tambahin pengecekan session_id kalau mau lebih aman
        if ($item->cart->session_id === session()->getId()) {
            $item->delete();
            return back()->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        return back()->with('error', 'Gagal menghapus item.');
    }
}
