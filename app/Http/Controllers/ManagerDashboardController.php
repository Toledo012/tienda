<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class ManagerDashboardController extends Controller
{
    public function index(): View
    {
        return view('manager.dashboard', [
            'totalUsers' => User::count(),
            'totalEmployees' => User::where('role', User::ROLE_EMPLEADO)->count(),
            'totalClients' => User::where('role', User::ROLE_CLIENTE)->count(),
            'totalProducts' => Product::count(),
        ]);
    }
}
