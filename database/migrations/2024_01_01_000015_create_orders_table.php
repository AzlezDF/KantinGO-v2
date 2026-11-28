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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_number')->unique();
            $table->enum('status', [
                'awaiting_confirmation',
                'accepted',
                'preparing',
                'ready_for_delivery',
                'delivering',
                'ready_for_pickup',
                'completed',
                'rejected',
            ])->default('awaiting_confirmation');
            $table->enum('fulfillment_method', ['pickup', 'delivery'])->default('pickup');
            $table->string('location_block')->nullable();
            $table->string('location_room')->nullable();
            $table->integer('total');
            $table->enum('payment_method', ['cash', 'qris'])->default('cash');
            $table->enum('payment_status', ['unpaid', 'awaiting_verification', 'paid'])->default('unpaid');
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('product_name');
            $table->integer('price');
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
