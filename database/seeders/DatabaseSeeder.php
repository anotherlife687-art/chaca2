<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
 {
 User::updateOrCreate(
    ['email' => 'admin1@gmail.com'], // pencarian berdasarkan email
    [
        'name' => 'Admin',
        'password' => Hash::make('12345678'),
        'role' => 'admin'
    ]
);

User::updateOrCreate(
    ['email' => 'guru1@gmail.com'],
    [
        'name' => 'Guru',
        'password' => Hash::make('12345678'),
        'role' => 'guru'
    ]
);

User::updateOrCreate(
    ['email' => 'siswa1@gmail.com'],
    [
        'name' => 'Siswa',
        'password' => Hash::make('12345678'),
        'role' => 'siswa'
    ]
);

    }
}
