<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('voucher_code')->nullable()->after('payment_method');
            $table->decimal('voucher_discount', 10, 2)->default(0)->after('voucher_code');
            $table->decimal('original_price', 10, 2)->nullable()->after('voucher_discount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['voucher_code', 'voucher_discount', 'original_price']);
        });
    }
};
