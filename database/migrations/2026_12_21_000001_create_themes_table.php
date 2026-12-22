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
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->boolean('is_default')->default(false);

            // JSON token groups (stored as jsonb on PostgreSQL automatically by Laravel 11+/12+)
            $table->json('light_tokens');
            $table->json('dark_tokens');
            $table->json('surface_tokens');
            $table->json('typography_tokens');
            $table->json('module_styles')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
