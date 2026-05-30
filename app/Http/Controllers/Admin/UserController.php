<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\AdminSampleData;

class UserController extends Controller
{
    public function index()
    {
        $users = AdminSampleData::collection('users');

        return view('admin.users.index', compact('users'));
    }

    public function edit(int $user)
    {
        $user = AdminSampleData::find('users', $user);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, int $user): RedirectResponse
    {
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(int $user): RedirectResponse
    {
        return redirect()->route('admin.users.index')->with('success', 'User account disabled.');
    }
}
