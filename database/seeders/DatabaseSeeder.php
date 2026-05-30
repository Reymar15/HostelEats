<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Food;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@hosteleats.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@hosteleats.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_admin' => false,
            ]
        );

        $branches = [
            [
                'name' => 'Main Campus Branch',
                'description' => 'Popular meals near the main campus.',
                'address' => 'Hostel Avenue, Main Campus',
                'phone' => '+234 800 000 0001',
                'email' => 'main@hosteleats.test',
                'is_active' => true,
            ],
            [
                'name' => 'South Hall Branch',
                'description' => 'Fast meals for South Hall residents.',
                'address' => 'South Hall Road',
                'phone' => '+234 800 000 0002',
                'email' => 'south@hosteleats.test',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branchData) {
            $branch = Branch::updateOrCreate(
                ['slug' => Str::slug($branchData['name'])],
                array_merge($branchData, ['slug' => Str::slug($branchData['name'])])
            );

            Food::updateOrCreate(
                ['slug' => $branch->slug . '-jollof-rice'],
                [
                    'branch_id' => $branch->id,
                    'name' => 'Jollof Rice',
                    'description' => 'Rice served with a rich pepper sauce.',
                    'price' => 2500,
                    'image' => null,
                    'is_featured' => true,
                    'is_available' => true,
                ]
            );

            Food::updateOrCreate(
                ['slug' => $branch->slug . '-fried-rice'],
                [
                    'branch_id' => $branch->id,
                    'name' => 'Fried Rice',
                    'description' => 'Classic fried rice with vegetables.',
                    'price' => 2800,
                    'image' => null,
                    'is_featured' => false,
                    'is_available' => true,
                ]
            );
        }

        $admin->carts()->delete();
    }
}