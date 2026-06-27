<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Course Modules (Sections)
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->integer('duration_minutes')->default(0);
            $table->integer('lessons_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Videos/Lessons
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('video_type', ['upload', 'youtube', 'vimeo', 'external'])->default('upload');
            $table->string('video_path')->nullable(); // local path for uploads
            $table->string('video_url')->nullable(); // URL for YouTube/Vimeo
            $table->string('youtube_id')->nullable();
            $table->string('vimeo_id')->nullable();
            $table->string('thumbnail')->nullable();
            $table->integer('duration_seconds')->default(0);
            $table->integer('order')->default(0);
            $table->boolean('is_preview')->default(false); // free preview?
            $table->boolean('is_active')->default(true);
            $table->integer('views_count')->default(0);
            $table->string('resources')->nullable(); // attached files
            $table->timestamps();
        });

        // Video progress tracking
        Schema::create('video_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('video_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->integer('watched_seconds')->default(0);
            $table->boolean('completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'video_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_progress');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('modules');
    }
};
