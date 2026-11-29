<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('payment_method', 20);                       // tunai | transfer
            $table->decimal('amount', 12, 2);
            $table->dateTime('payment_date');
            $table->string('payment_status', 30)->default('menunggu_konfirmasi')->index(); // menunggu_konfirmasi | lunas | ditolak
            $table->string('proof_of_payment')->nullable();             // path file bukti transfer
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
