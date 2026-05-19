<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->unique()->constrained('course_sessions')->cascadeOnDelete();
            $table->json('questions');
            $table->unsignedTinyInteger('pass_score')->default(60);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_exams');
    }
};
