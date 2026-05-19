<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->unique()->constrained('course_sessions')->cascadeOnDelete();
            $table->string('file_path');
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_videos');
    }
};
