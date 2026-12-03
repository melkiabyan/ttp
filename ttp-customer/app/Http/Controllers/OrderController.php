<?php

namespace App\Http\Controllers;

use App\Models\CartModel;
use App\Models\OrderitemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'customer_name' => 'required|string|max:255',
                'address'       => 'required|string',
                'email'         => 'required|email',
                'phone'         => 'required|string',
            ]);

            $cart = CartModel::with('items.product.discount')
                ->where('session_id', session()->getId())
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                DB::rollBack();
                return response()->json(['message' => 'Keranjang kosong!'], 400);
            }

            $productIds = $cart->items->pluck('product_id')->unique()->all();
            $lockedProducts = ProductModel::with('discount')
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart->items as $item) {
                $product = $lockedProducts->get($item->product_id);
                if (!$product) {
                    DB::rollBack();
                    return response()->json(['message' => 'Salah satu produk di keranjang tidak lagi tersedia.'], 422);
                }
                if ($product->stock < $item->quantity) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->stock} unit).",
                    ], 422);
                }
            }

            $getUnitPrice = function ($product) {
                $discount = $product->discount?->percent ?? 0;
                return $discount ? $product->price - ($product->price * $discount / 100) : $product->price;
            };

            $totalPrice = $cart->items->sum(function ($item) use ($lockedProducts, $getUnitPrice) {
                return $getUnitPrice($lockedProducts[$item->product_id]) * $item->quantity;
            });

            $order = new OrderModel();
            $order->customer_name = $request->customer_name;
            $order->address = $request->address;
            $order->email = $request->email;
            $order->phone = $request->phone;
            $order->total_price = $totalPrice;
            $order->status = 'Pending';
            $order->save();

            foreach ($cart->items as $item) {
                $product = $lockedProducts[$item->product_id];
                $unitPrice = $getUnitPrice($product);

                OrderitemModel::create([
                    'order_id'          => $order->id,
                    'product_id'        => $item->product_id,
                    'quantity'          => $item->quantity,
                    'price_at_purchase' => $unitPrice,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            DB::commit();
            return response()->json([
                'message' => 'Order berhasil disimpan',
                'order_id' => $order->id,
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
