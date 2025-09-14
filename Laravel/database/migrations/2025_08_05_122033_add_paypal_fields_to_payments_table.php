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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('paypal_order_id')->nullable()->after('user_id');
            $table->enum('status', ['PENDING', 'COMPLETED', 'FAILED'])->default('PENDING')->after('amount');
            $table->string('paypal_payer_email')->nullable()->after('transaction_id');
            $table->decimal('paypal_fees', 5, 2)->nullable()->after('paypal_payer_email');
            $table->decimal('paypal_net_amount', 5, 2)->nullable()->after('paypal_fees');

            // Indici per performance
            $table->index(['paypal_order_id']);
            $table->index(['status', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['paypal_order_id']);
            $table->dropIndex(['status', 'user_id']);

            $table->dropColumn([
                'paypal_order_id',
                'status',
                'paypal_payer_email',
                'paypal_fees',
                'paypal_net_amount'
            ]);
        });
    }
};
