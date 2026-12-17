<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scorings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Relasi ke tabel training_programs (opsional/nullable)
            $table->foreignId('program_id')->nullable()->constrained('training_programs')->onDelete('cascade');

            $table->string('session_type'); // Latihan Rutin, Kejuaraan, Simulasi, dll.
            $table->integer('distance')->nullable(); // Misal: 30, 50, 70
            $table->string('target_face')->nullable();
            
            // Detail Skor Sesi 1 (360 Point)
            $table->json('session_1_data')->nullable(); // Nilai per-end
            $table->integer('session_1_score')->default(0);
            
            // Detail Skor Sesi 2 (360 Point)
            $table->json('session_2_data')->nullable(); // Nilai per-end
            $table->integer('session_2_score')->default(0);

            // Akumulasi Total (720 Point)
            $table->integer('total_score')->default(0);
            $table->integer('total_x')->default(0);
            $table->integer('total_ten')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scorings');
    }
};