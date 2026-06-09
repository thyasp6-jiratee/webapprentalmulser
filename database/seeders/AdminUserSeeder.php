<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada
        $admin = User::where('email', 'admin@gamehub.com')->first();
        
        if (!$admin) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@gamehub.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]);
            echo "Admin user created successfully!\n";
        } else {
            echo "Admin user already exists!\n";
        }

        // Buat customer example jika belum ada
        $customer = User::where('email', 'customer@example.com')->first();
        
        if (!$customer) {
            User::create([
                'name' => 'Customer User',
                'email' => 'customer@example.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]);
            echo "Customer user created successfully!\n";
        } else {
            echo "Customer user already exists!\n";
        }
    }
}