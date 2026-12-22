<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables that support per-item UI overrides.
     */
    private array $tables = [
        'projects',
        'upcoming_projects',
        'skills',
        'qa_achievements',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'ui_config')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->json('ui_config')->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'ui_config')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('ui_config');
                });
            }
        }
    }
};
