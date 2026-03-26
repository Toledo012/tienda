<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ClientDashboardController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        return view('client.dashboard', [
            'featuredProducts' => $featuredProducts,
        ]);
    }
}
