<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Debug: Cek apakah table users ada
        $this->command->info('Checking users table...');
        
        try {
            $tableExists = DB::select("SHOW TABLES LIKE 'users'");
            if (empty($tableExists)) {
                $this->command->error('Users table does not exist!');
                return;
            }
            $this->command->info('Users table exists.');
        } catch (\Exception $e) {
            $this->command->error('Error checking table: ' . $e->getMessage());
            return;
        }

        // Nonaktifkan foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Hapus user yang sudah ada (gunakan delete instead of truncate)
        $this->command->info('Clearing existing users...');
        User::query()->delete();

        // Buat user demo
        $this->command->info('Creating demo users...');
        
        $users = [
            [
                'name' => 'Customer Demo',
                'email' => 'customer@demo.com',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'address' => 'Jl. Contoh Alamat No. 123, Jakarta Selatan',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'John Doe',
                'email' => 'john@demo.com',
                'password' => Hash::make('password'),
                'phone' => '081234567891',
                'address' => 'Jl. Merdeka No. 45, Jakarta Pusat',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@demo.com',
                'password' => Hash::make('password'),
                'phone' => '081234567892',
                'address' => 'Jl. Sudirman No. 78, Jakarta Selatan',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        // Insert menggunakan DB facade untuk menghindari model events
        foreach ($users as $userData) {
            try {
                DB::table('users')->insert($userData);
                $this->command->info('Created user: ' . $userData['email']);
            } catch (\Exception $e) {
                $this->command->error('Error creating user ' . $userData['email'] . ': ' . $e->getMessage());
            }
        }

        // Aktifkan kembali foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('User seeding completed!');
        $this->command->info('Demo credentials:');
        $this->command->info('Email: customer@demo.com | Password: password');
        $this->command->info('Email: john@demo.com | Password: password');
        $this->command->info('Email: jane@demo.com | Password: password');
    }
}