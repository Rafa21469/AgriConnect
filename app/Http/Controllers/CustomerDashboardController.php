<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        
        return view('dashboard.customer', [
            'user' => $user,
        ]);
    }
}
