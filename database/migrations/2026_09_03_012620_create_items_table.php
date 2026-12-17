<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah tabel items belum ada sebelum membuatnya
        if (!Schema::hasTable('items')) {
            Schema::create('items', function (Blueprint $table) {
                $table->id();
                $table->string('code');
                $table->string('name');
                $table->string('category');
                $table->integer('quantity')->default(1);
                $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
                $table->string('location')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};