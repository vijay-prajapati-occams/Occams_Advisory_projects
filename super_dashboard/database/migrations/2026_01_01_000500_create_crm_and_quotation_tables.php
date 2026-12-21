<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->string('status', 20)->default('new');
            $table->string('source', 40)->default('website');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('travel_package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('destination')->nullable();
            $table->date('travel_date')->nullable();
            $table->unsignedSmallInteger('adults')->nullable();
            $table->unsignedSmallInteger('children')->nullable();
            $table->string('budget', 120)->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['agency_id', 'status', 'created_at']);
            $table->index(['agency_id', 'email']);
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('travel_package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20)->default('inquiry');  // inquiry | quotation_request
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->string('destination')->nullable();
            $table->date('travel_date')->nullable();
            $table->unsignedSmallInteger('adults')->nullable();
            $table->unsignedSmallInteger('children')->nullable();
            $table->string('budget', 120)->nullable();
            $table->string('package_title')->nullable();     // snapshot of the package name at submission
            $table->text('message')->nullable();
            $table->string('source_url', 1000)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['agency_id', 'created_at']);
            $table->index(['agency_id', 'type']);
        });

        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 40);                      // created | status_changed | assigned | note_added | inquiry_received | quotation_sent
            $table->string('description', 500);
            $table->jsonb('meta')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['lead_id', 'created_at']);
        });

        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('travel_package_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('revision_of_id')->nullable()->constrained('quotations')->nullOnDelete();
            $table->string('number', 40);
            $table->unsignedSmallInteger('version')->default(1);
            $table->string('status', 20)->default('draft');
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone', 40)->nullable();
            $table->string('destination')->nullable();
            $table->string('package_title')->nullable();
            $table->date('travel_start')->nullable();
            $table->date('travel_end')->nullable();
            $table->unsignedSmallInteger('adults')->default(1);
            $table->unsignedSmallInteger('children')->default(0);
            $table->decimal('adult_price', 12, 2)->default(0);
            $table->decimal('child_price', 12, 2)->default(0);
            $table->char('currency', 3)->default('USD');
            $table->jsonb('hotels')->nullable();             // [{name, location, nights, room_type}]
            $table->jsonb('activities')->nullable();         // string[]
            $table->jsonb('transfers')->nullable();          // string[]
            $table->decimal('tax_rate', 5, 2)->default(0);   // percent
            $table->string('discount_type', 10)->default('none'); // none | percent | fixed
            $table->decimal('discount_value', 12, 2)->default(0);
            // Stored results – historical quotations never recalculate from live package prices.
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->jsonb('snapshot')->nullable();           // agency branding/contact + package + calculation at issue time
            $table->date('valid_until')->nullable();
            $table->text('terms')->nullable();
            $table->text('notes')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['agency_id', 'number', 'version']);
            $table->index(['agency_id', 'status', 'created_at']);
        });

        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->default('extra');    // extra | hotel | activity | transfer
            $table->string('description', 500);
            $table->decimal('quantity', 10, 2)->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('lead_notes');
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('leads');
    }
};
