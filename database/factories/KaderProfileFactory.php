<?php

namespace Database\Factories;

use App\Models\KaderProfile;
use App\Models\User;
use App\Models\Komisariat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KaderProfile>
 */
class KaderProfileFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\KaderProfile>
     */
    protected $model = KaderProfile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nik' => $this->faker->unique()->numerify('##########'),
            'nama' => $this->faker->name(),
            'komisariat_id' => Komisariat::factory(),
            'jurusan' => 'Hukum',
            'pt' => 'Universitas Brawijaya',
            'golongan_darah' => $this->faker->randomElement(['A', 'B', 'AB', 'O']),
            'no_whatsapp' => $this->faker->phoneNumber(),
            'alamat_malang' => $this->faker->address(),
            'profile_completed' => $this->faker->boolean(80),
            'verified_by_admin' => $this->faker->boolean(60),
        ];
    }
}