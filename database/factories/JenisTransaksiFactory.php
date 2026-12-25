<?php

namespace Database\Factories;

use App\Models\JenisTransaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JenisTransaksi>
 */
class JenisTransaksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'nama_transaksi' => fake()->unique()->creditCardType(), 

        ];
    }
}