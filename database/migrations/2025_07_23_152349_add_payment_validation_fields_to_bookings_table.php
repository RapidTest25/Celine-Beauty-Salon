<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'payment_status')) {
                $table->string('payment_status')->default('pending')->after('status');
            }
            if (!Schema::hasColumn('bookings', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('bookings', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('payment_proof');
            }
            if (!Schema::hasColumn('bookings', 'payment_validated_at')) {
                $table->timestamp('payment_validated_at')->nullable()->after('admin_notes');
            }
            if (!Schema::hasColumn('bookings', 'validated_by')) {
                $table->unsignedBigInteger('validated_by')->nullable()->after('payment_validated_at');
                $table->foreign('validated_by')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'validated_by')) {
                $table->dropForeign(['validated_by']);
            }
            $columns = ['payment_status', 'payment_proof', 'admin_notes', 'payment_validated_at', 'validated_by'];
            $existing = array_filter($columns, fn($col) => Schema::hasColumn('bookings', $col));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};
