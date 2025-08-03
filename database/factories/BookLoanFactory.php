<?php

namespace Database\Factories;

use App\Models\BookLoan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BookLoan>
 */
class BookLoanFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\BookLoan>
     */
    protected $model = BookLoan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $borrowedAt = $this->faker->dateTimeBetween('-30 days', 'now');
        $dueDate = $this->faker->dateTimeBetween($borrowedAt, '+14 days');
        $status = $this->faker->randomElement(['borrowed', 'returned', 'overdue']);
        
        return [
            'book_id' => Book::factory(),
            'user_id' => User::factory(),
            'borrowed_at' => $borrowedAt,
            'due_date' => $dueDate,
            'returned_at' => $status === 'returned' ? $this->faker->dateTimeBetween($borrowedAt, 'now') : null,
            'status' => $status,
            'notes' => $this->faker->optional()->sentence(),
            'approved_by' => User::factory(),
        ];
    }
}