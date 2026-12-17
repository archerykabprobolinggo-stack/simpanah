<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('atlas_recommendations')) {
            Schema::create('atlas_recommendations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('athlete_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('scoring_id')->nullable()->constrained('scorings')->cascadeOnDelete(); // <-- Ganti scoring_session_id ke scoring_id
                $table->string('status_performa')->nullable();
                $table->string('penyesuaian_volume')->nullable();
                $table->string('rekomendasi_jarak')->nullable();
                $table->text('recommended_program');
                $table->text('notes')->nullable();
                $table->enum('status_approval', ['pending', 'approved', 'modified', 'rejected'])->default('pending');
                $table->text('coach_notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('atlas_recommendations');
    }
};