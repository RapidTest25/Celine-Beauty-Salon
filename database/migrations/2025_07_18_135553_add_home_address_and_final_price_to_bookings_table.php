<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'home_address')) {
                $table->text('home_address')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('bookings', 'final_price')) {
                $table->integer('final_price')->nullable()->after('home_address');
            }
        });
    }
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = ['home_address', 'final_price'];
            $existing = array_filter($columns, fn($col) => Schema::hasColumn('bookings', $col));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};
