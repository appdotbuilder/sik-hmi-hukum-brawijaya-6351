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
        Schema::create('kader_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nik')->unique()->nullable();
            $table->string('photo_path')->nullable()->comment('Profile photo path');
            $table->string('nama')->comment('Full name of the kader');
            $table->foreignId('komisariat_id')->constrained();
            $table->string('jurusan')->default('Hukum')->comment('Major/Department');
            $table->string('pt')->default('Universitas Brawijaya')->comment('University name');
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O'])->nullable()->comment('Blood type');
            $table->string('no_whatsapp')->nullable()->comment('WhatsApp number');
            $table->text('alamat_malang')->nullable()->comment('Address in Malang');
            $table->boolean('profile_completed')->default(false)->comment('Profile completion status');
            $table->boolean('verified_by_admin')->default(false)->comment('Admin verification status');
            $table->timestamps();
            
            $table->index('nik');
            $table->index('user_id');
            $table->index('komisariat_id');
            $table->index('profile_completed');
            $table->index('verified_by_admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kader_profiles');
    }
};