<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::query()->orderBy('name')->get();

        $foods = Food::query()
            ->with('branch')
            ->when($request->filled('branch'), function ($query) use ($request) {
                $query->where('branch_id', $request->integer('branch'));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('q') . '%');
            });

        if (Schema::hasColumn('foods', 'is_available')) {
            $foods->where(function ($query) {
                $query->whereNull('is_available')->orWhere('is_available', true);
            });
        }

        if ($request->boolean('featured') && Schema::hasColumn('foods', 'is_featured')) {
            $foods->where('is_featured', true);
        }

        $foods = $foods->latest()->paginate(12)->withQueryString();

        return view('menu.index', compact('branches', 'foods'));
    }
}