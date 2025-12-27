<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Hapus data admin yang sudah ada
        DB::table('admins')->delete();

        // Buat admin baru
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'name' => 'Administrator Fotocopy'
        ]);

        $this->command->info('Admin user created:');
        $this->command->info('Username: admin');
        $this->command->info('Password: password');
    }
}