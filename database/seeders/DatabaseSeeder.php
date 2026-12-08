<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun demo untuk login ke aplikasi.
        User::firstOrCreate(
            ['email' => 'admin@simplert.test'],
            [
                'name' => 'Admin Rumah Tangga',
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            KategoriSeeder::class,
            BarangSeeder::class,
        ]);
    }
}
