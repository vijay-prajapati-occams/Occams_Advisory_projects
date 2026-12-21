<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);                      // home | packages | about | contact | legal | thank_you | custom
            $table->string('title');
            $table->string('slug');                          // "" for the homepage
            $table->string('status', 20)->default('draft');  // draft | published
            $table->boolean('is_system')->default(false);    // generated pages cannot be deleted
            $table->boolean('requires_review')->default(false); // legal placeholders awaiting human review
            $table->boolean('show_in_sitemap')->default(true);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->string('seo_robots', 40)->nullable();
            $table->foreignId('og_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            // The page_sections rows are the editable draft. Publishing freezes them here,
            // and the public site only ever renders this snapshot.
            $table->jsonb('published_sections')->nullable();
            $table->boolean('has_unpublished_changes')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['agency_id', 'slug']);
            $table->index(['agency_id', 'type']);
        });

        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('website_page_id')->constrained()->cascadeOnDelete();
            $table->string('type', 40);                      // App\Enums\SectionType
            $table->string('label')->nullable();             // editor-facing name
            $table->string('variant', 40)->nullable();       // optional theme layout variation
            $table->jsonb('data');                           // validated against the section schema
            $table->boolean('is_visible')->default(true);
            $table->boolean('hide_on_mobile')->default(false);
            $table->boolean('hide_on_desktop')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['website_page_id', 'sort_order']);
        });

        Schema::create('page_section_media', function (Blueprint $table) {
            $table->foreignId('page_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_asset_id')->constrained()->cascadeOnDelete();
            $table->primary(['page_section_id', 'media_asset_id']);
        });

        Schema::create('navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->string('location', 30);                  // header | footer | legal
            $table->string('name');
            $table->timestamps();
            $table->unique(['agency_id', 'location']);
        });

        Schema::create('navigation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('navigation_menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('navigation_items')->cascadeOnDelete();
            $table->string('label');
            $table->string('type', 20)->default('page');     // page | packages | url
            $table->foreignId('website_page_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('url', 500)->nullable();
            $table->boolean('open_in_new_tab')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['navigation_menu_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_items');
        Schema::dropIfExists('navigation_menus');
        Schema::dropIfExists('page_section_media');
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('website_pages');
    }
};
