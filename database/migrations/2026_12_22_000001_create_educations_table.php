<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('degree');
            $table->string('institution');
            $table->string('location')->nullable();
            $table->string('period')->nullable(); // e.g., "2023 – 2026"
            $table->string('status_badge')->nullable(); // e.g., "4 Semesters Completed"
            $table->text('summary')->nullable();
            $table->string('score_label')->nullable(); // e.g., "Avg SGPA"
            $table->string('score_value')->nullable(); // e.g., "8.08 / 10"
            $table->json('semesters')->nullable(); // [{label, sgpa}]
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
