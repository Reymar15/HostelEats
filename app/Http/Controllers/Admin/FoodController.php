<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\AdminSampleData;

class FoodController extends Controller
{
    public function index()
    {
        $foods = AdminSampleData::collection('foods');
        $branches = AdminSampleData::collection('branches');
        $categories = $foods->pluck('category')->unique()->values();

        return view('admin.foods.index', compact('foods', 'branches', 'categories'));
    }

    public function create()
    {
        $branches = AdminSampleData::collection('branches');

        return view('admin.foods.create', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('admin.foods.index')->with('success', 'Food created successfully.');
    }

    public function edit(int $food)
    {
        $food = AdminSampleData::find('foods', $food);
        $branches = AdminSampleData::collection('branches');

        return view('admin.foods.edit', compact('food', 'branches'));
    }

    public function update(Request $request, int $food): RedirectResponse
    {
        return redirect()->route('admin.foods.index')->with('success', 'Food updated successfully.');
    }

    public function destroy(int $food): RedirectResponse
    {
        return redirect()->route('admin.foods.index')->with('success', 'Food deleted successfully.');
    }
}
