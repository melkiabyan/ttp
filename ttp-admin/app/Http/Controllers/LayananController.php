<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Kontraktor;
use App\Models\Layanan;
use App\Models\Service;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::withCount(['products', 'services', 'kontraktors'])->get();
        $services = Service::with('layanan')->get();
        $kontraktors = Kontraktor::with('layanan')->get();

        return view('layanans.index', compact('layanans', 'services', 'kontraktors'));
    }

    public function storeLayanan(Request $request)
    {
        $validated = $request->validate([
            'jenis_layanan' => ['required', 'string', 'max:255'],
        ]);

        Layanan::create($validated);

        return redirect()->route('layanans.index')->with('success', 'Kategori layanan berhasil ditambahkan.');
    }

    public function destroyLayanan(Layanan $layanan)
    {
        if ($layanan->products()->exists() || $layanan->services()->exists() || $layanan->kontraktors()->exists()) {
            return redirect()->route('layanans.index')->with(
                'error',
                'Kategori layanan "' . $layanan->jenis_layanan . '" tidak dapat dihapus karena masih digunakan oleh produk, service, atau kontraktor.'
            );
        }

        $layanan->delete();

        return redirect()->route('layanans.index')->with('success', 'Kategori layanan berhasil dihapus.');
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'jenis_service' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'layanan_id' => ['required', 'exists:layanan,id'],
        ]);

        Service::create($validated);

        return redirect()->route('layanans.index')->with('success', 'Item service berhasil ditambahkan.');
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'jenis_service' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'layanan_id' => ['required', 'exists:layanan,id'],
        ]);

        $service->update($validated);

        return redirect()->route('layanans.index')->with('success', 'Item service "' . $service->jenis_service . '" berhasil diperbarui.');
    }

    public function storeKontraktor(Request $request)
    {
        $validated = $request->validate([
            'jenis_kontraktor' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'layanan_id' => ['required', 'exists:layanan,id'],
        ]);

        Kontraktor::create($validated);

        return redirect()->route('layanans.index')->with('success', 'Item kontraktor berhasil ditambahkan.');
    }

    public function updateKontraktor(Request $request, Kontraktor $kontraktor)
    {
        $validated = $request->validate([
            'jenis_kontraktor' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'layanan_id' => ['required', 'exists:layanan,id'],
        ]);

        $kontraktor->update($validated);

        return redirect()->route('layanans.index')->with('success', 'Item kontraktor "' . $kontraktor->jenis_kontraktor . '" berhasil diperbarui.');
    }

    public function destroyService(Service $service)
    {
        $service->delete();
        return redirect()->route('layanans.index')->with('success', 'Service dihapus.');
    }

    public function destroyKontraktor(Kontraktor $kontraktor)
    {
        $kontraktor->delete();
        return redirect()->route('layanans.index')->with('success', 'Kontraktor dihapus.');
    }

    public function carts()
    {
        $allActiveCarts = Cart::with('items.product.discount')->has('items')->get();
        $totalActiveCarts = $allActiveCarts->count();
        $totalItemsInCarts = $allActiveCarts->sum(fn ($c) => $c->items->sum('quantity'));
        $estimatedValue = $allActiveCarts->sum(fn ($c) => $c->items->sum(
            fn ($item) => ($item->product?->final_price ?? 0) * $item->quantity
        ));

        $carts = Cart::with('items.product.discount')
            ->has('items')
            ->latest('updated_at')
            ->paginate(15);

        return view('carts.index', compact('carts', 'totalActiveCarts', 'totalItemsInCarts', 'estimatedValue'));
    }

    public function destroyCart(Cart $cart)
    {
        $cart->items()->delete();
        $cart->delete();

        return redirect()->route('carts.index')->with('success', 'Data keranjang pengunjung berhasil dihapus.');
    }

    public function clearAllCarts()
    {
        CartItem::query()->delete();
        Cart::query()->delete();

        return redirect()->route('carts.index')->with('success', 'Semua data keranjang aktif berhasil dibersihkan.');
    }
}
