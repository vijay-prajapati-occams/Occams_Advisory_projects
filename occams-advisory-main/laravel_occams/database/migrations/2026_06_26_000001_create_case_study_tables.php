<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_study_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('sequence')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('case_study_authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_category_id')->constrained('case_study_categories')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('case_study_authors')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('sequence')->default(0);
            $table->date('case_study_date')->nullable();
            $table->text('description')->nullable();
            $table->longText('overview')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('video_path')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->text('seo_description')->nullable();
            $table->boolean('is_recommended')->default(false);
            $table->boolean('active')->default(false);
            $table->unsignedInteger('play_count')->default(0);
            $table->timestamps();
        });

        Schema::create('case_study_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_id')->constrained('case_studies')->cascadeOnDelete();
            $table->string('ip_address', 64);
            $table->timestamps();
        });

        Schema::create('case_study_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_id')->constrained('case_studies')->cascadeOnDelete();
            $table->string('ip_address', 64);
            $table->timestamps();
            $table->unique(['case_study_id', 'ip_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_study_likes');
        Schema::dropIfExists('case_study_views');
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('case_study_authors');
        Schema::dropIfExists('case_study_categories');
    }
};
