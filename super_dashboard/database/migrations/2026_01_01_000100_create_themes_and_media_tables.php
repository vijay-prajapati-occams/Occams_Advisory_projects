<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();           // luxe-voyage, nova-travel, ...
            $table->string('name');
            $table->string('style');
            $table->text('description');
            $table->string('ideal_for')->nullable();
            $table->jsonb('default_tokens');            // validated colour tokens
            $table->jsonb('fonts');                     // {display, body}
            $table->jsonb('features')->nullable();      // animation / layout capability flags
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('theme_presets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theme_id')->nullable()->constrained()->cascadeOnDelete(); // null = works with every theme
            $table->string('name');
            $table->jsonb('tokens');
            $table->boolean('is_system')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // agency_id is added (with FK) in the agencies migration.
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agency_id')->nullable()->index(); // null = shared/global library
            $table->string('disk', 40);
            $table->string('path');
            $table->string('filename');
            $table->string('original_name')->nullable();
            $table->string('mime_type', 120);
            $table->string('kind', 20)->default('image');  // image | video | document
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('title')->nullable();
            $table->string('alt_text', 500)->nullable();
            $table->string('caption', 500)->nullable();
            $table->string('credit', 500)->nullable();     // photographer / licence attribution
            $table->string('source_url', 1000)->nullable();
            $table->string('folder', 120)->default('general')->index();
            $table->jsonb('variants')->nullable();         // {"480": "path", "960": "path", ...}
            $table->jsonb('tags')->nullable();             // free-form labels used for search and auto-selection
            $table->string('checksum', 64)->nullable()->index();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['agency_id', 'folder']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('theme_presets');
        Schema::dropIfExists('themes');
    }
};
