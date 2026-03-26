<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class EmployeeDashboardController extends Controller
{
    public function index(): View
    {
        return view('employee.dashboard', [
            'totalProducts' => Product::count(),
            'activeProducts' => Product::where('is_active', true)->count(),
            'lowStockProducts' => Product::where('stock', '<', 10)->count(),
        ]);
    }
}
