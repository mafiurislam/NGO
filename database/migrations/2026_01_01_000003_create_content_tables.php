<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->date('activity_date')->nullable();
            $table->string('location')->nullable();
            $table->string('featured_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->json('video_links')->nullable();
            $table->string('related_document')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('Organization Events');
            $table->enum('media_type', ['photo', 'video', 'youtube'])->default('photo');
            $table->string('file_path')->nullable();
            $table->string('youtube_url')->nullable();
            $table->text('caption')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('news_notices', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['news', 'notice', 'announcement', 'update'])->default('news');
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->date('publication_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->default('Official Document');
            $table->string('file_path');
            $table->date('publication_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('news_notices');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('activities');
    }
};
