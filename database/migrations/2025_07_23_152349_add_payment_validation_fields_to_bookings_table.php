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
            $table->string('payment_status')->default('pending')->after('status'); // pending, paid, failed
            $table->string('payment_proof')->nullable()->after('payment_status'); // path to payment proof image
            $table->text('admin_notes')->nullable()->after('payment_proof'); // admin notes for validation
            $table->timestamp('payment_validated_at')->nullable()->after('admin_notes'); // when payment was validated
            $table->unsignedBigInteger('validated_by')->nullable()->after('payment_validated_at'); // admin who validated
            
            // Add foreign key for validated_by
            $table->foreign('validated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['validated_by']);
            $table->dropColumn([
                'payment_status',
                'payment_proof', 
                'admin_notes',
                'payment_validated_at',
                'validated_by'
            ]);
        });
    }
};
