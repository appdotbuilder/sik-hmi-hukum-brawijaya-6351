<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\BookLoan
 *
 * @property int $id
 * @property int $book_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $borrowed_at
 * @property \Illuminate\Support\Carbon $due_date
 * @property \Illuminate\Support\Carbon|null $returned_at
 * @property string $status
 * @property string|null $notes
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Book $book
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $approver
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan query()
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereBookId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereBorrowedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereReturnedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookLoan whereUpdatedAt($value)
 * @method static \Database\Factories\BookLoanFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class BookLoan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'book_id',
        'user_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
        'notes',
        'approved_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'borrowed_at' => 'date',
        'due_date' => 'date',
        'returned_at' => 'date',
    ];

    /**
     * Get the book being loaned.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the user who borrowed the book.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who approved the loan.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if loan is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'borrowed' && $this->due_date->isPast();
    }

    /**
     * Mark loan as returned.
     */
    public function markAsReturned(): void
    {
        $this->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        // Increase available quantity
        $this->book->increment('available_quantity');
    }
}