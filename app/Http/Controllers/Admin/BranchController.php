<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\AdminSampleData;

class BranchController extends Controller
{
    public function index()
    {
        $branches = AdminSampleData::collection('branches');

        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('admin.branches.index')->with('success', 'Branch created successfully.');
    }

    public function edit(int $branch)
    {
        $branch = AdminSampleData::find('branches', $branch);

        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, int $branch): RedirectResponse
    {
        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully.');
    }

    public function destroy(int $branch): RedirectResponse
    {
        return redirect()->route('admin.branches.index')->with('success', 'Branch deleted successfully.');
    }
}
