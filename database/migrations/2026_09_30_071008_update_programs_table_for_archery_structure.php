<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tentukan nama tabel yang digunakan (training_programs atau programs)
        $tableName = Schema::hasTable('training_programs') ? 'training_programs' : (Schema::hasTable('programs') ? 'programs' : null);

        if ($tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'phase')) {
                    $table->string('phase')->nullable()->after('title');
                }
                if (!Schema::hasColumn($tableName, 'category')) {
                    $table->string('category')->nullable()->after('phase');
                }
                if (!Schema::hasColumn($tableName, 'exercise_type')) {
                    $table->string('exercise_type')->nullable()->after('category');
                }
            });
        }
    }

    public function down(): void
    {
        $tableName = Schema::hasTable('training_programs') ? 'training_programs' : (Schema::hasTable('programs') ? 'programs' : null);

        if ($tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $columns = ['phase', 'category', 'exercise_type'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn($tableName, $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};