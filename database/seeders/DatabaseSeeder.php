<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RumahSakit;
use App\Models\Pasien;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'nama' => 'Admin',
            'username' => 'admin123',
            'password' => Hash::make('password'),
            'remember_token' => null,
        ]);

        $rumahSakit = RumahSakit::factory(10)->create();

        foreach ($rumahSakit as $rs) {
            Pasien::factory(5)->create([
                'rumah_sakit_id' => $rs->id,
            ]);
        }
    }
}
