<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = Order::with(['items.product', 'shipment'])->latest();

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(12)->withQueryString();
        $statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];

        return view('orders.index', compact('orders', 'statuses', 'status', 'search'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'shipment']);
        $statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];

        return view('orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Pending,Processing,Shipped,Completed,Cancelled'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'provider' => ['nullable', 'string', 'max:255'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'shipped_date' => ['nullable', 'date'],
            'delivered_date' => ['nullable', 'date'],
        ]);

        $order->update([
            'status' => $validated['status'],
            'shipping_cost' => $validated['shipping_cost'] ?? $order->shipping_cost,
        ]);

        if (!empty($validated['provider']) || !empty($validated['tracking_number'])) {
            Shipment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'provider' => $validated['provider'] ?? '-',
                    'tracking_number' => $validated['tracking_number'] ?? '-',
                    'shipped_date' => $validated['shipped_date'] ?? null,
                    'delivered_date' => $validated['delivered_date'] ?? null,
                ]
            );
        }

        return redirect()->route('orders.show', $order)->with('success', 'Status order #' . $order->id . ' berhasil diperbarui ke ' . $validated['status'] . '.');
    }

    public function destroy(Order $order)
    {
        $orderId = $order->id;

        DB::transaction(function () use ($order) {
            $order->shipment()->delete();
            $order->items()->delete();
            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Order #' . $orderId . ' berhasil dihapus.');
    }
}
