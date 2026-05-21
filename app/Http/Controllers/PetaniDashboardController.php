<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class PetaniDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $productCount = Product::where('user_id', $user->id)->count();
        
        return view('dashboard.petani', [
            'user' => $user,
            'productCount' => $productCount,
        ]);
    }
}
