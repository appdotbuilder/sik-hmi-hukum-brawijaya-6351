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
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Event/activity name');
            $table->text('description')->nullable()->comment('Event description');
            $table->foreignId('bidang_id')->constrained();
            $table->string('program_kegiatan')->comment('Program kegiatan name');
            $table->datetime('start_time')->comment('Event start time');
            $table->datetime('end_time')->comment('Event end time');
            $table->enum('status', ['open', 'closed'])->default('open')->comment('Attendance status');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index('bidang_id');
            $table->index('status');
            $table->index('start_time');
            $table->index(['bidang_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};