<?php

namespace App\Http\Controllers;

use App\Models\KontraktorModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;

class LayananController extends Controller
{
    public function rental()
    {
        $rentalUnits = ProductModel::with(['category', 'discount'])
            ->where(function ($q) {
                $q->where('is_rentable', true)
                  ->orWhere('layanan_id', 2);
            })
            ->latest()
            ->get();

        return view('customer.frontend.layanan.rental', compact('rentalUnits'));
    }

    public function perbaikan()
    {
        $services = ServiceModel::with('layanan')->orderBy('id')->get();
        return view('customer.frontend.layanan.perbaikan', compact('services'));
    }

    public function kontraktor()
    {
        $kontraktors = KontraktorModel::with(['details', 'layanan'])->orderBy('id')->get();
        return view('customer.frontend.layanan.kontraktor', compact('kontraktors'));
    }

    public function transportasi()
    {
        return view('customer.frontend.layanan.transportasi');
    }
}
