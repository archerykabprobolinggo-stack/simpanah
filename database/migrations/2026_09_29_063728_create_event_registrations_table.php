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
    Schema::create('event_registrations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('event_id')->constrained()->onDelete('cascade');
        $table->foreignId('athlete_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('coach_id')->constrained('users')->onDelete('cascade'); // Coach yang mendaftarkan
        $table->string('division')->nullable(); // contoh: Recurve 70m, Barebow 20m
        $table->string('category')->nullable(); // contoh: U-15 Putra, Umum Putri
        $table->enum('admin_status', ['pending', 'diproses', 'terdaftar', 'ditolak'])->default('pending');
        $table->text('notes')->nullable(); // Catatan tambahan dari Coach/Admin
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
