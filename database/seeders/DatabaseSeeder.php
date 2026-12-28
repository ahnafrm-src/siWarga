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
        // User::factory(10)->create();

        User::create([
            'name' => 'ketuaRT',
            'email' => 'erte1026@gmail.com',
            'password' => Hash::make('ketuaRT'),
            'role' => 'rt'
        ]);
        User::create([
            'name' => 'adminbesar',
            'email' => 'adminbesar@gmail.com',
            'password' => Hash::make('adminbesarsaja'),
            'role' => 'admin'
        ]);
        User::create([
            'name' => 'toni',
            'email' => 'toni@gmail.com',
            'password' => Hash::make('0000000000000000'),
            'role' => 'kepala'
        ]);

        $kepala = User::create([
            'name' => 'anto',
            'email' => 'anto@gmail.com',
            'password' => Hash::make('1111111111111111'),
            'role' => 'kepala'
        ]);

        $kepala->kepalaKeluarga()->create([
            'no_kk' => '1111111111111111',
            'nama_kepala' => 'anto gimang',
            'alamat' => 'kepuh well done',
            'no_hp' => '098789085189118'
        ]);
    }
}
