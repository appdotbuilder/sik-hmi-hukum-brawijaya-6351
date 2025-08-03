<?php

namespace Database\Factories;

use App\Models\AbsensiRecord;
use App\Models\Absensi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AbsensiRecord>
 */
class AbsensiRecordFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\AbsensiRecord>
     */
    protected $model = AbsensiRecord::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'absensi_id' => Absensi::factory(),
            'user_id' => User::factory(),
            'attended_at' => $this->faker->dateTimeThisMonth(),
            'status' => $this->faker->randomElement(['hadir', 'izin', 'alpha']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}