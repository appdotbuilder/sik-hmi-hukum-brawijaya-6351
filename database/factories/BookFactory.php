<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Book>
     */
    protected $model = Book::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['print', 'digital']);
        
        return [
            'title' => $this->faker->sentence(4),
            'author' => $this->faker->name(),
            'isbn' => $this->faker->isbn13(),
            'description' => $this->faker->paragraph(),
            'type' => $type,
            'category' => $this->faker->randomElement(['buku', 'artikel_jurnal', 'esai', 'kti']),
            'file_path' => $type === 'digital' ? $this->faker->filePath() : null,
            'quantity' => $type === 'print' ? $this->faker->numberBetween(1, 5) : 1,
            'available_quantity' => $type === 'print' ? $this->faker->numberBetween(1, 5) : 1,
            'is_kader_work' => $this->faker->boolean(30),
            'created_by' => User::factory(),
        ];
    }
}