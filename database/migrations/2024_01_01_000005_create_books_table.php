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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('Book title');
            $table->string('author')->comment('Book author');
            $table->string('isbn')->nullable()->comment('ISBN number');
            $table->text('description')->nullable()->comment('Book description');
            $table->enum('type', ['print', 'digital'])->comment('Book type');
            $table->enum('category', ['buku', 'artikel_jurnal', 'esai', 'kti'])->comment('Book category');
            $table->string('file_path')->nullable()->comment('Digital file path');
            $table->integer('quantity')->default(1)->comment('Number of copies for print books');
            $table->integer('available_quantity')->default(1)->comment('Available copies for borrowing');
            $table->boolean('is_kader_work')->default(false)->comment('Work created by kader');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index('title');
            $table->index('author');
            $table->index('type');
            $table->index('category');
            $table->index('is_kader_work');
            $table->index(['type', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};