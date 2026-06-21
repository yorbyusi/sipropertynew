<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update units.status
        DB::statement("ALTER TABLE units MODIFY status VARCHAR(50) NOT NULL DEFAULT 'available'");

        // Update bookings.status
        DB::statement("ALTER TABLE bookings MODIFY status VARCHAR(50) NOT NULL DEFAULT 'pending'");

        // Add columns to bookings
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('bookings', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }
        });

        // Add columns to billings
        Schema::table('billings', function (Blueprint $table) {
            if (!Schema::hasColumn('billings', 'booking_id')) {
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
            }
            if (!Schema::hasColumn('billings', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });

        // Add status to payments
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'status')) {
                $table->string('status')->default('paid');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::table('billings', function (Blueprint $table) {
            if (Schema::hasColumn('billings', 'booking_id')) {
                $table->dropForeign(['booking_id']);
                $table->dropColumn('booking_id');
            }
            if (Schema::hasColumn('billings', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'approved_by')) {
                $table->dropForeign(['approved_by']);
                $table->dropColumn('approved_by');
            }
            if (Schema::hasColumn('bookings', 'approved_at')) {
                $table->dropColumn('approved_at');
            }
        });

        // For enums, reverting completely to enum is tricky. 
        // We leave them as VARCHAR(50) to prevent data loss.
    }
};
