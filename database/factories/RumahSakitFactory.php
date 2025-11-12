<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RumahSakitFactory extends Factory
{
    protected $model = \App\Models\RumahSakit::class;

    public function definition(): array
    {
        return [
            'nama_rumah_sakit' => $this->faker->company . ' Hospital',
            'alamat' => $this->faker->address,
            'email' => $this->faker->unique()->safeEmail,
            'telepon' => $this->faker->phoneNumber,
        ];
    }
}
