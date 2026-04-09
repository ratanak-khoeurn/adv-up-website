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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');
            $table->integer('user_id');
            $table->dateTime('order_date');
            $table->enum('status', [
                'Pending',
                'Processing',
                'Shipped',
                'Delivered',
                'Cancelled'
            ]);
            $table->decimal('total_amount');
            $table->enum('payment_method',[
                'Cash',
                'Credit Card',
                'PayPal',
                'Bank Transfer'
            ]);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
