<?php

namespace App\Support;

use Illuminate\Support\Collection;

class AdminSampleData
{
    public static function all(): array
    {
        if (! session()->has('admin_sample_data')) {
            session(['admin_sample_data' => self::defaults()]);
        }

        return session('admin_sample_data');
    }

    public static function put(string $key, array $items): void
    {
        $data = self::all();
        $data[$key] = $items;

        session(['admin_sample_data' => $data]);
    }

    public static function collection(string $key): Collection
    {
        return collect(self::all()[$key] ?? []);
    }

    public static function stats(): array
    {
        $data = self::all();
        $orders = collect($data['orders']);
        $foods = collect($data['foods']);
        $users = collect($data['users']);
        $branches = collect($data['branches']);

        return [
            'orders' => $orders->count(),
            'revenue' => $orders->sum('total'),
            'foods' => $foods->count(),
            'users' => $users->count(),
            'branches' => $branches->where('status', 'active')->count(),
            'pendingOrders' => $orders->where('status', 'pending')->count(),
        ];
    }

    public static function find(string $key, int|string $id): ?array
    {
        return self::collection($key)->firstWhere('id', (int) $id);
    }

    public static function defaults(): array
    {
        return [
            'branches' => [
                ['id' => 1, 'name' => 'North Block Kitchen', 'address' => 'Hostel Block A', 'phone' => '+91 90000 10101', 'email' => 'north@hosteleats.test', 'foods_count' => 18, 'status' => 'active', 'logo' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=200&q=80'],
                ['id' => 2, 'name' => 'Central Mess Cafe', 'address' => 'Hostel Block C', 'phone' => '+91 90000 20202', 'email' => 'central@hosteleats.test', 'foods_count' => 24, 'status' => 'active', 'logo' => 'https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=200&q=80'],
                ['id' => 3, 'name' => 'South Wing Snacks', 'address' => 'Hostel Block E', 'phone' => '+91 90000 30303', 'email' => 'south@hosteleats.test', 'foods_count' => 12, 'status' => 'inactive', 'logo' => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=200&q=80'],
                ['id' => 4, 'name' => 'Night Canteen', 'address' => 'Sports Complex Gate', 'phone' => '+91 90000 40404', 'email' => 'night@hosteleats.test', 'foods_count' => 16, 'status' => 'active', 'logo' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=200&q=80'],
            ],
            'foods' => [
                ['id' => 101, 'name' => 'Paneer Butter Bowl', 'branch' => 'Central Mess Cafe', 'category' => 'Meals', 'price' => 145, 'stock' => 18, 'status' => 'available', 'orders' => 86, 'image' => 'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?auto=format&fit=crop&w=400&q=80'],
                ['id' => 102, 'name' => 'Chicken Roll', 'branch' => 'North Block Kitchen', 'category' => 'Snacks', 'price' => 90, 'stock' => 7, 'status' => 'available', 'orders' => 74, 'image' => 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?auto=format&fit=crop&w=400&q=80'],
                ['id' => 103, 'name' => 'Masala Dosa', 'branch' => 'South Wing Snacks', 'category' => 'Breakfast', 'price' => 75, 'stock' => 4, 'status' => 'available', 'orders' => 69, 'image' => 'https://images.unsplash.com/photo-1668236543090-82eba5ee5976?auto=format&fit=crop&w=400&q=80'],
                ['id' => 104, 'name' => 'Veg Fried Rice', 'branch' => 'Central Mess Cafe', 'category' => 'Meals', 'price' => 110, 'stock' => 12, 'status' => 'available', 'orders' => 58, 'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=400&q=80'],
                ['id' => 105, 'name' => 'Cold Coffee', 'branch' => 'Night Canteen', 'category' => 'Drinks', 'price' => 65, 'stock' => 3, 'status' => 'unavailable', 'orders' => 44, 'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=400&q=80'],
                ['id' => 106, 'name' => 'Egg Maggi', 'branch' => 'Night Canteen', 'category' => 'Snacks', 'price' => 55, 'stock' => 21, 'status' => 'available', 'orders' => 39, 'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=400&q=80'],
            ],
            'orders' => [
                ['id' => 24018, 'customer' => 'Aarav Mehta', 'email' => 'aarav@example.com', 'branch' => 'Central Mess Cafe', 'date' => '2026-05-29 19:35', 'status' => 'pending', 'total' => 255, 'items' => [['name' => 'Paneer Butter Bowl', 'quantity' => 1, 'price' => 145], ['name' => 'Veg Fried Rice', 'quantity' => 1, 'price' => 110]]],
                ['id' => 24017, 'customer' => 'Diya Nair', 'email' => 'diya@example.com', 'branch' => 'North Block Kitchen', 'date' => '2026-05-29 18:50', 'status' => 'preparing', 'total' => 180, 'items' => [['name' => 'Chicken Roll', 'quantity' => 2, 'price' => 90]]],
                ['id' => 24016, 'customer' => 'Kabir Singh', 'email' => 'kabir@example.com', 'branch' => 'Night Canteen', 'date' => '2026-05-29 17:20', 'status' => 'delivered', 'total' => 120, 'items' => [['name' => 'Egg Maggi', 'quantity' => 1, 'price' => 55], ['name' => 'Cold Coffee', 'quantity' => 1, 'price' => 65]]],
                ['id' => 24015, 'customer' => 'Meera Iyer', 'email' => 'meera@example.com', 'branch' => 'South Wing Snacks', 'date' => '2026-05-28 21:05', 'status' => 'cancelled', 'total' => 75, 'items' => [['name' => 'Masala Dosa', 'quantity' => 1, 'price' => 75]]],
                ['id' => 24014, 'customer' => 'Rohan Das', 'email' => 'rohan@example.com', 'branch' => 'Central Mess Cafe', 'date' => '2026-05-28 13:40', 'status' => 'delivered', 'total' => 290, 'items' => [['name' => 'Paneer Butter Bowl', 'quantity' => 2, 'price' => 145]]],
            ],
            'users' => [
                ['id' => 501, 'name' => 'Aarav Mehta', 'email' => 'aarav@example.com', 'hostel_block' => 'Block A', 'status' => 'active', 'avatar' => 'https://i.pravatar.cc/120?img=12'],
                ['id' => 502, 'name' => 'Diya Nair', 'email' => 'diya@example.com', 'hostel_block' => 'Block C', 'status' => 'active', 'avatar' => 'https://i.pravatar.cc/120?img=32'],
                ['id' => 503, 'name' => 'Kabir Singh', 'email' => 'kabir@example.com', 'hostel_block' => 'Block B', 'status' => 'disabled', 'avatar' => 'https://i.pravatar.cc/120?img=15'],
                ['id' => 504, 'name' => 'Meera Iyer', 'email' => 'meera@example.com', 'hostel_block' => 'Block E', 'status' => 'active', 'avatar' => 'https://i.pravatar.cc/120?img=47'],
                ['id' => 505, 'name' => 'Rohan Das', 'email' => 'rohan@example.com', 'hostel_block' => 'Block D', 'status' => 'active', 'avatar' => 'https://i.pravatar.cc/120?img=53'],
            ],
            'activity' => [
                ['type' => 'order', 'message' => 'New order #24018 from Aarav Mehta', 'time' => '2 min ago'],
                ['type' => 'stock', 'message' => 'Cold Coffee stock is running low', 'time' => '11 min ago'],
                ['type' => 'branch', 'message' => 'Night Canteen switched to active', 'time' => '28 min ago'],
                ['type' => 'user', 'message' => 'Diya Nair updated hostel block', 'time' => '1 hr ago'],
            ],
            'analytics' => [
                'dailyOrders' => [32, 44, 38, 51, 63, 57, 72],
                'revenue' => [4300, 6200, 5100, 7600, 8900, 8100, 10400],
                'foodLabels' => ['Paneer Bowl', 'Chicken Roll', 'Masala Dosa', 'Fried Rice', 'Cold Coffee'],
                'foodOrders' => [86, 74, 69, 58, 44],
                'branchLabels' => ['Central', 'North', 'Night', 'South'],
                'branchOrders' => [128, 96, 83, 62],
            ],
        ];
    }
}
