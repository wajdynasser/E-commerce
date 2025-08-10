<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // تأكد من أن دور "super_admin" موجود
               Role::firstOrCreate(
            ['name' => 'super_admin'],
            ['description' => 'المشرف العام']
        );

        Role::firstOrCreate(
            ['name' => 'admin'],
            ['description' => 'مدير النظام']
        );

        Role::firstOrCreate(
            ['name' => 'user'],
            ['description' => 'مستخدم عادي']
        );

        // إنشاء مستخدم Super Admin
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'first_name' => 'Ali',
                'last_name' => 'Nasser',
                'password' => Hash::make('password123'),
                'role_id' => 1,
                'is_active' => true,
                'profile_image' => null,
                'email_verified_at' => now(),
            ]
        );
    }
}
