<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Film;
use App\Models\Payment;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // $this->call([AdminSeeder::class]);

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // ----- USER -----
            User::factory(15)->free()->create(); // 15 utenti senza abbonamento premium
            User::factory(15)->premium()->create(); // 15 utenti con abbonamento premium

        // ----- FILM -----
            Film::factory(20)->create(); // 20 film premium
            Film::factory(10)->free()->create(); // 10 film free

        // ----- PAYMENT -----
        Payment::factory(15)->completed()->create(); // 15 pagamenti completati
        Payment::factory(15)->pending()->create(); // 5 pagamenti in pending
    }
}
