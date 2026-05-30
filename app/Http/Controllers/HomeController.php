<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Food;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function welcome()
    {
        $featuredFoods = Food::query()
            ->with('branch')
            ->when(Schema::hasColumn('foods', 'is_available'), function ($query) {
                $query->where(function ($inner) {
                    $inner->whereNull('is_available')->orWhere('is_available', true);
                });
            })
            ->when(Schema::hasColumn('foods', 'is_featured'), fn ($query) => $query->where('is_featured', true))
            ->latest()
            ->take(8)
            ->get();

        $branches = Branch::query()
            ->when(Schema::hasColumn('branches', 'is_active'), function ($query) {
                $query->where(function ($inner) {
                    $inner->whereNull('is_active')->orWhere('is_active', true);
                });
            })
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('featuredFoods', 'branches'));
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $orders = collect(session('orders', []))
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        $cartCount = collect(session('cart', []))->sum(fn ($item) => (int) data_get($item, 'quantity', 0));

        return view('dashboard', compact('orders', 'cartCount'));
    }
}
