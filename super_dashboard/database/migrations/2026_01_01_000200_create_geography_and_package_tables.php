<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->char('iso2', 2)->unique();
            $table->string('continent', 40)->nullable();
            $table->char('currency_code', 3)->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->timestamps();
            $table->unique(['country_id', 'slug']);
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->restrictOnDelete();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 20)->default('city');   // country | region | city | area
            $table->string('tagline')->nullable();
            $table->text('summary')->nullable();
            $table->text('description')->nullable();
            $table->string('best_time')->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->foreignId('hero_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('card_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('package_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description', 500)->nullable();
            $table->string('icon', 60)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('travel_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->restrictOnDelete();
            $table->foreignId('package_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('city')->nullable();
            $table->unsignedSmallInteger('duration_days');
            $table->unsignedSmallInteger('duration_nights');
            $table->string('short_description', 500)->nullable();
            $table->text('description')->nullable();
            $table->jsonb('highlights')->nullable();                 // string[]
            $table->decimal('starting_price', 12, 2)->nullable();
            $table->char('currency', 3)->default('USD');
            $table->string('pricing_type', 20)->default('per_person');
            $table->boolean('is_sample_pricing')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('cover_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('banner_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('video_url', 500)->nullable();
            $table->jsonb('accommodation')->nullable();              // [{name, category, location, nights, room_type}]
            $table->text('transfers')->nullable();
            $table->text('visa_info')->nullable();
            $table->text('travel_notes')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('terms')->nullable();
            $table->jsonb('faqs')->nullable();                       // [{question, answer}]
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamp('content_updated_at')->nullable();     // bumps tenant caches when master content changes
            $table->timestamps();
            $table->softDeletes();
            $table->index(['destination_id', 'status']);
            $table->index(['status', 'is_featured', 'sort_order']);
        });

        Schema::create('package_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_package_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('day_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->jsonb('activities')->nullable();   // string[]
            $table->string('hotel')->nullable();
            $table->string('transfers', 500)->nullable();
            $table->jsonb('meals')->nullable();        // ["breakfast","lunch","dinner"]
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['travel_package_id', 'sort_order']);
        });

        Schema::create('package_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_itinerary_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('gallery');  // gallery | day
            $table->string('caption', 500)->nullable();
            $table->string('alt_text', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['travel_package_id', 'role', 'sort_order']);
        });

        Schema::create('package_inclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_package_id')->constrained()->cascadeOnDelete();
            $table->string('text', 500);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_exclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_package_id')->constrained()->cascadeOnDelete();
            $table->string('text', 500);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_related', function (Blueprint $table) {
            $table->foreignId('travel_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('related_package_id')->constrained('travel_packages')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['travel_package_id', 'related_package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_related');
        Schema::dropIfExists('package_exclusions');
        Schema::dropIfExists('package_inclusions');
        Schema::dropIfExists('package_media');
        Schema::dropIfExists('package_itineraries');
        Schema::dropIfExists('travel_packages');
        Schema::dropIfExists('package_categories');
        Schema::dropIfExists('destinations');
        Schema::dropIfExists('regions');
        Schema::dropIfExists('countries');
    }
};
