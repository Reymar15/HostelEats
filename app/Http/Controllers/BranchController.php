<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Support\Facades\Schema;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::query()
            ->withCount('foods')
            ->latest()
            ->paginate(12);

        return view('branches.index', compact('branches'));
    }

    public function show(Branch $branch)
    {
        $branch->load([
            'foods' => function ($query) {
                $query->latest();

                if (Schema::hasColumn('foods', 'is_available')) {
                    $query->where(function ($inner) {
                        $inner->whereNull('is_available')->orWhere('is_available', true);
                    });
                }
            },
        ]);

        return view('branches.show', compact('branch'));
    }
}