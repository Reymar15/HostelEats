<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminSampleData;

class DashboardController extends Controller
{
    public function index()
    {
        $data = AdminSampleData::all();
        $stats = AdminSampleData::stats();
        $orders = collect($data['orders']);
        $foods = collect($data['foods']);
        $branches = collect($data['branches']);
        $users = collect($data['users']);
        $activity = collect($data['activity']);
        $analytics = $data['analytics'];
        $recentOrders = $orders->take(5);

        return view('admin.dashboard', compact('stats', 'orders', 'foods', 'branches', 'users', 'activity', 'analytics', 'recentOrders'));
    }

    public function analytics()
    {
        $data = AdminSampleData::all();
        $analytics = $data['analytics'];
        $orders = collect($data['orders']);
        $foods = collect($data['foods']);
        $branches = collect($data['branches']);

        return view('admin.analytics', compact('analytics', 'orders', 'foods', 'branches'));
    }

    public function reports()
    {
        $data = AdminSampleData::all();
        $stats = AdminSampleData::stats();
        $orders = collect($data['orders']);
        $foods = collect($data['foods']);
        $branches = collect($data['branches']);

        return view('admin.reports', compact('stats', 'orders', 'foods', 'branches'));
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
