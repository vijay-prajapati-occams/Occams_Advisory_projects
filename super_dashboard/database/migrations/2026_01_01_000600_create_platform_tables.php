<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->nullable()->constrained()->cascadeOnDelete(); // null = platform default
            $table->string('event', 60);                     // inquiry_received | quotation_requested | ...
            $table->string('channel', 20)->default('mail');
            $table->boolean('is_enabled')->default(true);
            $table->jsonb('recipients')->nullable();         // extra e-mail addresses
            $table->timestamps();
            $table->unique(['agency_id', 'event', 'channel']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 80)->index();           // agency.created, package.updated, ...
            $table->nullableMorphs('subject');
            $table->string('description', 500);
            $table->jsonb('changes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });

        Schema::create('platform_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->jsonb('value')->nullable();
            $table->timestamps();
        });

        // Server-side wizard state. The UUID doubles as the idempotency key for generation.
        Schema::create('website_drafts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained()->nullOnDelete(); // set once generated
            $table->unsignedTinyInteger('step')->default(1);
            $table->jsonb('payload');
            $table->timestamps();
        });

        Schema::create('agency_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('filename');
            $table->string('status', 20)->default('pending'); // pending | processing | completed | failed
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->jsonb('results')->nullable();            // per-row outcome
            $table->timestamps();
        });

        // Privacy-friendly aggregate analytics: one row per agency / day / path.
        Schema::create('page_view_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('travel_package_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->string('path', 300);
            $table->unsignedBigInteger('views')->default(0);
            $table->unique(['agency_id', 'date', 'path']);
            $table->index(['agency_id', 'date']);
            $table->index(['travel_package_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_view_stats');
        Schema::dropIfExists('agency_imports');
        Schema::dropIfExists('website_drafts');
        Schema::dropIfExists('platform_settings');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notification_settings');
    }
};
