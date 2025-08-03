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
        Schema::create('komisariats', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Name of the komisariat');
            $table->string('code')->unique()->comment('Unique code for the komisariat');
            $table->text('description')->nullable()->comment('Description of the komisariat');
            $table->timestamps();
            
            $table->index('name');
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komisariats');
    }
};