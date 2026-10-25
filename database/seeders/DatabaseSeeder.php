<?php

namespace Database\Seeders;

use App\Models\setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        setting::updateOrCreate(
            ['id' => 1],
            [
                'nama_desa' => 'Bumdes Marindal 2',
                'email' => 'halo@desamarindal2.id',
                'alamat' => 'Jl. Raya Marindal 2 No. 1, Medan',
                'deskripsi' => 'Portal resmi Bumdes Marindal 2 dan UMKM lokal.',
            ]
        );

        User::updateOrCreate(
            ['email' => 'superadmin@desamarindal2.id'],
            [
                'name' => 'Super Admin',
                'role' => 'superadmin',
                'password' => 'password',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@desamarindal2.id'],
            [
                'name' => 'Admin Desa',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]
        );

        $this->call([
            UmkmSeeder::class,
            BumdesProductSeeder::class,
            AgendaSeeder::class,
        ]);
    }
}
