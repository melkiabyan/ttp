<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class CustomerAssetsController extends Controller
{
    public function index()
    {
        $featuredProducts = ProductModel::with(['category', 'discount'])
            ->latest()
            ->take(4)
            ->get();

        $totalProducts = ProductModel::count();
        $totalCategories = CategoryModel::count();

        return view('customer.frontend.home', compact('featuredProducts', 'totalProducts', 'totalCategories'));
    }
}
