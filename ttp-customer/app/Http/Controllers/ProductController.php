<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use App\Models\DiscountModel;
use App\Models\ProductModel;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $activeCategory = $request->query('category');
        $sort = $request->query('sort', 'latest');

        $query = ProductModel::with('discount', 'category');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'discount':
                $query->orderByRaw('discount_id IS NULL, price ASC');
                break;
            default:
                $query->latest();
                break;
        }

        $dataProduct = $query->get();
        $dataCategory = CategoryModel::orderBy('name')->get();
        $activeDiscount = DiscountModel::orderByDesc('percent')->first();

        return view(
            'customer.frontend.product',
            compact('dataProduct', 'dataCategory', 'search', 'activeCategory', 'sort', 'activeDiscount')
        );
    }

    public function show($id)
    {
        $product = ProductModel::with('category', 'discount')->findOrFail($id);
        return view('customer.frontend.product-detail', compact('product'));
    }
}
