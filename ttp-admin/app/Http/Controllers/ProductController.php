<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Discount;
use App\Models\Layanan;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');

        $query = Product::with(['category', 'discount', 'layanan'])->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $discounts = Discount::orderBy('name')->get();
        $layanans = Layanan::orderBy('id')->get();

        return view('products.index', compact('products', 'categories', 'discounts', 'layanans', 'search', 'categoryId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'layanan_id' => ['nullable', 'exists:layanan,id'],
            'discount_id' => ['nullable', 'exists:discounts,id'],
            'is_rentable' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('products', 'public');
            }
        }

        Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'category_id' => $validated['category_id'],
            'layanan_id' => $validated['layanan_id'] ?? 1,
            'discount_id' => $validated['discount_id'] ?: null,
            'is_rentable' => $request->boolean('is_rentable'),
            'images' => $imagePaths,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan dan langsung tampil di website customer.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'layanan_id' => ['nullable', 'exists:layanan,id'],
            'discount_id' => ['nullable', 'exists:discounts,id'],
            'is_rentable' => ['nullable', 'boolean'],
            'remove_images' => ['nullable', 'array'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $currentImages = is_array($product->images) ? $product->images : [];
        $removeImages = $request->input('remove_images', []);

        if (!empty($removeImages)) {
            $currentImages = array_values(array_filter($currentImages, function ($img) use ($removeImages) {
                if (in_array($img, $removeImages, true)) {
                    Storage::disk('public')->delete($img);
                    return false;
                }
                return true;
            }));
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $currentImages[] = $file->store('products', 'public');
            }
        }

        $product->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'category_id' => $validated['category_id'],
            'layanan_id' => $validated['layanan_id'] ?? 1,
            'discount_id' => $validated['discount_id'] ?: null,
            'is_rentable' => $request->boolean('is_rentable'),
            'images' => $currentImages,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return redirect()->route('products.index')->with('error', 'Produk tidak bisa dihapus karena sudah memiliki riwayat order.');
        }

        foreach (($product->images ?? []) as $img) {
            Storage::disk('public')->delete($img);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
