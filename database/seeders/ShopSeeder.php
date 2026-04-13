<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin.otoproject@gmail.com'],
            [
                'name' => 'Admin Otoproject',
                'password' => Hash::make('OtoAdmin123'),
                'is_admin' => true,
            ]
        );

        // Create protected categories
        $protectedCategories = [
            ['name' => 'Comfort', 'slug' => 'comfort', 'is_protected' => true],
            ['name' => 'Safety', 'slug' => 'safety', 'is_protected' => true],
            ['name' => 'Style', 'slug' => 'style', 'is_protected' => true],
            ['name' => 'Fungsional', 'slug' => 'fungsional', 'is_protected' => true],
        ];

        foreach ($protectedCategories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
