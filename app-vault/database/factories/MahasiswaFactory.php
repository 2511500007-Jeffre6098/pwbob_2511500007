<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<mahasiswa>
 */
class MahasiswaFactory extends Factory
{
   protected $model = Mahasiswa::class;

    public function definition(): array
    {
        return [
            'jurusan_id' => Jurusan::inRandomOrder()->first()->id,
            'nim' => $this->faker->unique()->numerify('240####'),
            'nama' => $this->faker->name(),
            'angkatan' => $this->faker->numberBetween(2022, 2025),
            'semester' => $this->faker->numberBetween(1, 8),
            'alamat' => $this->faker->address(),
        ];
    }
}
