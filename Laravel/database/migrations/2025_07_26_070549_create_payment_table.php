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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->enum('subscription_duration', ['1 month', '3 month', '12 month']); // durata abbonamento - 3 opzioni disponibili
            $table->decimal('amount', 5, 2 ); // costo abbonamento
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // id utente che effettua pagamento
            $table->string('transaction_id')->nullable(); // id transazione del provider
            $table->timestamp('subscription_starts_at'); // data inizio abbonamento premium
            $table->timestamp('subscription_ends_at'); // data fine abbonamento premium
            $table->timestamp('payment_completed_at')->nullable(); // data pagamento completato
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
