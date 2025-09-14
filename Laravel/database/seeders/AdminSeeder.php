<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // creazione admin
        $newAdmin = Admin::firstOrCreate(['email' => 'marco.rossi@gmail.com'], [
            'name' => 'Marco',
            'email' => 'marco.rossi@gmail.com',
            'password' => Hash::make('?1Password23'),
            'is_active' => true,
            'last_login_at' => null,
            'failed_login_attempts' => 0
        ]);
    }
}
