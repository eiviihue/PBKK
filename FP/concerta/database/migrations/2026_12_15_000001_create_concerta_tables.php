<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('role_name', 50)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('id')->constrained('roles')->nullOnDelete();
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('customer')->after('password');
            }
            $table->string('phone', 25)->nullable()->after('role');
            $table->string('status', 20)->default('active')->after('phone');
        });

        Schema::create('event_categories', function (Blueprint $table) {
            $table->id();
            $table->string('category_name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('category_id')->constrained('event_categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('event_name', 180);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->string('poster', 255)->nullable();
            $table->date('event_date');
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->string('venue', 150);
            $table->string('address', 255);
            $table->boolean('is_popular')->default(false);
            $table->string('status', 20)->default('published');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('ticket_name', 80);
            $table->integer('price');
            $table->integer('quota');
            $table->integer('reserved_qty')->default(0);
            $table->integer('sold_qty')->default(0);
            $table->integer('max_per_order')->default(4);
            $table->dateTime('sale_start')->nullable();
            $table->dateTime('sale_end')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('booking_date');
            $table->string('attendee_name', 120);
            $table->string('attendee_email', 120);
            $table->string('attendee_phone', 25)->nullable();
            $table->integer('subtotal');
            $table->integer('admin_fee')->default(10000);
            $table->integer('discount')->default(0);
            $table->integer('total_amount');
            $table->string('status', 25)->default('Pending');
            $table->dateTime('expired_at')->nullable();
            $table->timestamps();
            $table->index(['event_id', 'user_id', 'status']);
        });

        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('ticket_category_id')->constrained('ticket_categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('quantity');
            $table->integer('unit_price');
            $table->integer('subtotal');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('payment_reference', 60)->unique();
            $table->string('payment_method', 50);
            $table->integer('amount');
            $table->string('payment_status', 25)->default('Pending');
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('gateway_event_id', 80)->nullable();
            $table->text('payload')->nullable();
            $table->boolean('signature_valid')->default(true);
            $table->dateTime('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('e_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_item_id')->constrained('booking_items')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('ticket_code', 50)->unique();
            $table->string('attendee_name', 120);
            $table->string('attendee_email', 120);
            $table->string('qr_token', 80)->unique();
            $table->string('status', 20)->default('Valid');
            $table->dateTime('issued_at');
            $table->timestamps();
        });

        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('e_ticket_id')->constrained('e_tickets')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('officer_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('checkin_time');
            $table->string('status', 25)->default('Checked-In');
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('activity', 100);
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('event_officers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('officer_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->dateTime('assigned_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'event_officers', 'activity_logs', 'check_ins', 'e_tickets',
            'payment_logs', 'payments', 'booking_items', 'bookings',
            'ticket_categories', 'events', 'event_categories', 'roles',
        ] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
