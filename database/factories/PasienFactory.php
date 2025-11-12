<?php

namespace Database\Factories;

use App\Models\RumahSakit;
use Illuminate\Database\Eloquent\Factories\Factory;

class PasienFactory extends Factory
{
    protected $model = \App\Models\Pasien::class;

    public function definition(): array
    {
        return [
            'nama_pasien' => $this->faker->name,
            'alamat' => $this->faker->address,
            'no_telpon' => $this->faker->phoneNumber,
            'rumah_sakit_id' => RumahSakit::factory(),
        ];
    }
}
