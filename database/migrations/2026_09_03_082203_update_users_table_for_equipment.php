<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'riser_handle')) {
                $table->string('riser_handle')->nullable();
            }
            if (!Schema::hasColumn('users', 'limbs')) {
                $table->string('limbs')->nullable();
            }
            if (!Schema::hasColumn('users', 'sight')) {
                $table->string('sight')->nullable();
            }
            if (!Schema::hasColumn('users', 'stabilizer')) {
                $table->string('stabilizer')->nullable();
            }
            if (!Schema::hasColumn('users', 'arrow')) {
                $table->string('arrow')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = ['riser_handle', 'limbs', 'sight', 'stabilizer', 'arrow'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};