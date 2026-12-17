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
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('organizer')->nullable(); // Penyelenggara
        $table->text('description')->nullable();
        $table->string('location');
        $table->date('event_date');
        $table->date('event_end_date')->nullable();
        $table->date('registration_deadline'); // Batas pendaftaran untuk Coach
        $table->string('thb_file')->nullable(); // Path file lampiran THB / PDF
        $table->string('poster')->nullable(); // Gambar Poster Event
        $table->enum('status', ['draft', 'published', 'completed', 'cancelled'])->default('draft');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
