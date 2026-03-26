<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PurchaseRequestController extends Controller
{
    public function index(): View
    {
        return view('employee.purchase-requests.index');
    }
}
