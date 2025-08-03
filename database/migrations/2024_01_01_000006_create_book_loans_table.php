<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('book_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('borrowed_at')->comment('Date when book was borrowed');
            $table->date('due_date')->comment('Due date for returning book');
            $table->date('returned_at')->nullable()->comment('Date when book was returned');
            $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed')->comment('Loan status');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index('book_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('due_date');
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_loans');
    }
};