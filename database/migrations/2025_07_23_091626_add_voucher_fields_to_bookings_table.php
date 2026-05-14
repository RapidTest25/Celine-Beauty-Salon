<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'voucher_code')) {
                $table->string('voucher_code')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('bookings', 'voucher_discount')) {
                $table->decimal('voucher_discount', 10, 2)->default(0)->after('voucher_code');
            }
            if (!Schema::hasColumn('bookings', 'original_price')) {
                $table->decimal('original_price', 10, 2)->nullable()->after('voucher_discount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = ['voucher_code', 'voucher_discount', 'original_price'];
            $existing = array_filter($columns, fn($col) => Schema::hasColumn('bookings', $col));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};
