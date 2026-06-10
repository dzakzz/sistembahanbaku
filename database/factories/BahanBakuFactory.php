<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BahanBaku>
 */
class BahanBakuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $satuanList = ['kg', 'gram', 'liter', 'ml', 'pcs', 'pack', 'box'];

        return [
            'nama' => $this->faker->words(3, true),
            'satuan' => $this->faker->randomElement($satuanList),
            'deskripsi' => $this->faker->paragraph(2),
        ];
    }
}
