<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('order_date')->index();
            $table->date('estimated_completion')->nullable();
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('payment_status', 30)->default('belum_dibayar')->index();
            $table->string('order_status', 30)->default('menunggu_konfirmasi')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
