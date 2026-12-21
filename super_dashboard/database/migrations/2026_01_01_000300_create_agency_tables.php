<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();                                   // the tenant id
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('theme_id')->constrained()->restrictOnDelete();
            $table->string('tagline')->nullable();
            $table->string('short_description', 600)->nullable();
            $table->text('about')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('country', 120)->nullable();
            $table->jsonb('social_links')->nullable();      // {facebook, instagram, ...}
            $table->jsonb('business_hours')->nullable();    // [{label, value}]
            $table->boolean('is_demo')->default(true);      // demo sites stay noindex
            $table->string('preview_token', 64)->unique();
            $table->uuid('idempotency_key')->nullable()->unique();
            $table->foreignId('cloned_from_id')->nullable()->constrained('agencies')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->unsignedBigInteger('content_version')->default(1); // cache-busting key
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('media_assets', function (Blueprint $table) {
            $table->foreign('agency_id')->references('id')->on('agencies')->nullOnDelete();
        });

        Schema::create('agency_domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->string('host')->unique();               // normalised, lower-case, no port
            $table->string('type', 20);                     // subdomain | custom
            $table->string('status', 20)->default('pending')->index();
            $table->boolean('is_primary')->default(false);
            $table->string('verification_token', 64)->nullable();
            $table->string('verification_method', 20)->nullable(); // txt | cname
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('last_checked_at')->nullable();
            $table->string('last_error', 500)->nullable();
            $table->string('ssl_status', 20)->default('pending');
            $table->timestamps();
            $table->index(['agency_id', 'is_primary']);
        });

        Schema::create('agency_branding', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('logo_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('logo_light_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('favicon_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->jsonb('tokens');                         // validated colour tokens
            $table->jsonb('fonts')->nullable();              // {display, body} overrides
            $table->string('header_style', 40)->default('default');
            $table->string('footer_style', 40)->default('default');
            $table->jsonb('theme_options')->nullable();      // per-theme switches (3D globe on/off, etc.)
            $table->timestamps();
        });

        Schema::create('agency_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->unique()->constrained()->cascadeOnDelete();
            $table->char('currency', 3)->default('USD');
            $table->string('locale', 10)->default('en');
            $table->string('timezone', 60)->default('UTC');
            $table->string('seo_title')->nullable();
            $table->string('seo_title_suffix')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->foreignId('og_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('robots', 40)->default('index,follow');   // demo sites are forced to noindex regardless
            $table->string('package_indexing', 30)->default('customised_only'); // all | customised_only | none
            $table->text('robots_txt_extra')->nullable();
            $table->boolean('show_whatsapp_button')->default(true);
            $table->boolean('show_sample_price_label')->default(true);
            $table->jsonb('lead_notification_emails')->nullable();
            $table->jsonb('extra')->nullable();
            $table->timestamps();
        });

        Schema::create('agency_destinations', function (Blueprint $table) {
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['agency_id', 'destination_id']);
        });

        // Restricted admins only see the agencies they are assigned to.
        Schema::create('agency_user', function (Blueprint $table) {
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['agency_id', 'user_id']);
        });

        Schema::create('agency_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('travel_package_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->jsonb('collections')->nullable();        // ["popular","offers",...] homepage collections
            $table->timestamps();
            $table->unique(['agency_id', 'travel_package_id']);
            $table->index(['agency_id', 'is_visible', 'sort_order']);
        });

        // Every column is nullable: NULL means "inherit from the master package".
        Schema::create('agency_package_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_package_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->char('currency', 3)->nullable();
            $table->string('short_description', 500)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('cover_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('promo_label', 60)->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_package_overrides');
        Schema::dropIfExists('agency_packages');
        Schema::dropIfExists('agency_user');
        Schema::dropIfExists('agency_destinations');
        Schema::dropIfExists('agency_settings');
        Schema::dropIfExists('agency_branding');
        Schema::dropIfExists('agency_domains');
        Schema::table('media_assets', fn (Blueprint $table) => $table->dropForeign(['agency_id']));
        Schema::dropIfExists('agencies');
    }
};
