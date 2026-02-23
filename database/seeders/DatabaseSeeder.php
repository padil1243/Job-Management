<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Fadhil',
            'email' => 'admin01@gmail.com',
            'jabatan' => 'Admin',
            'password' => Hash::make('19788484'),
            'is_tugas' => false,
        ]);

        User::create([
            'nama' => 'Leonardo',
            'email' => 'karyawan01@gmail.com',
            'jabatan' => 'Karyawan',
            'password' => Hash::make('19090907'),
            'is_tugas' => false,
        ]);



         User::create([
            'nama' => 'syaifullah',
            'email' => 'karyawan02@gmail.com',
            'jabatan' => 'Karyawan',
            'password' => Hash::make('11111111'),
            'is_tugas' => false,
        ]);

         User::create([
            'nama' => 'anto',
            'email' => 'karyawan05@gmail.com',
            'jabatan' => 'Karyawan',
            'password' => Hash::make('11111112'),
            'is_tugas' => false,
        ]);
    }
}
