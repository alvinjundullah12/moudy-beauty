<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('role')->default('customer')->after('password');
            $table->text('notes')->nullable()->after('role');
        });

        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category'); // nails, lashes, additional, wedding, nail_tour
            $table->string('badge_label')->default('Treatment');
            $table->unsignedInteger('price');
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->text('short_description');
            $table->text('description');
            $table->json('ritual_steps')->nullable();
            $table->json('inclusions')->nullable();
            $table->string('image_url')->default('/images/treatment-nail-art.jpg');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('design_references', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // nails, lashes, wedding, nail_tour
            $table->string('style'); // minimalist, glitter, french, flower, marble, custom
            $table->string('image_url');
            $table->text('description');
            $table->unsignedInteger('views_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->date('uploaded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('schedule_slots', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('slot_time', 10); // 11:00, 13:00, 15:00, 17:00, 19:00
            $table->string('service_type')->default('studio'); // studio, wedding, nail_tour
            $table->string('status')->default('available'); // available, booked, blocked
            $table->string('event_title')->nullable();
            $table->string('event_location')->nullable();
            $table->string('block_reason')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->timestamps();

            $table->unique(['date', 'slot_time']);
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('service_type')->default('studio'); // studio, wedding, nail_tour
            $table->date('booking_date');
            $table->string('slot_time', 10);
            $table->unsignedInteger('guest_count')->default(1);
            $table->foreignId('design_reference_id')->nullable()->constrained('design_references')->nullOnDelete();
            $table->longText('custom_design_preview')->nullable();
            $table->string('event_location')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_price');
            $table->unsignedInteger('dp_amount')->default(50000);
            $table->string('status')->default('menunggu_dp'); // menunggu_dp, verifikasi_admin, dikonfirmasi, selesai, dibatalkan
            $table->date('reschedule_requested_date')->nullable();
            $table->string('reschedule_requested_slot', 10)->nullable();
            $table->text('reschedule_reason')->nullable();
            $table->string('reschedule_status')->default('none'); // none, pending, approved, rejected
            $table->string('reminder_channel')->default('whatsapp'); // whatsapp, email
            $table->string('reminder_sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('treatment_id')->nullable()->constrained('treatments')->nullOnDelete();
            $table->string('treatment_name');
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('payment_type')->default('dp'); // dp, pelunasan
            $table->unsignedInteger('amount');
            $table->string('method')->default('transfer_bank'); // transfer_bank, qris, tunai
            $table->longText('proof_url')->nullable();
            $table->string('proof_file_name')->nullable();
            $table->string('status')->default('pending'); // pending, verified, rejected
            $table->string('verified_by')->nullable();
            $table->string('verified_at')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('treatment_label');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('content');
            $table->string('photo_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('salon_settings', function (Blueprint $table) {
            $table->id();
            $table->string('salon_name');
            $table->string('slogan');
            $table->string('sub_slogan');
            $table->text('about_story');
            $table->text('vision');
            $table->json('missions')->nullable();
            $table->string('address');
            $table->string('maps_url');
            $table->string('whatsapp_number');
            $table->string('email');
            $table->string('weekday_hours');
            $table->string('sunday_hours');
            $table->string('instagram_handle');
            $table->string('tiktok_handle');
            $table->string('bank_name');
            $table->string('bank_account');
            $table->string('bank_holder');
            $table->unsignedInteger('default_dp_amount')->default(50000);
            $table->unsignedInteger('late_tolerance_minutes')->default(15);
            $table->boolean('auto_reminder_enabled')->default(true);
            $table->unsignedInteger('reminder_hours_before')->default(24);
            $table->text('reminder_template');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('actor_name');
            $table->string('action');
            $table->string('target');
            $table->text('summary');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('salon_settings');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('booking_details');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('schedule_slots');
        Schema::dropIfExists('design_references');
        Schema::dropIfExists('treatments');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'notes']);
        });
    }
};
