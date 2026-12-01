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
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('tracking_no')->unique();
            $t->string('product_name');
            $t->string('product_code');
            $t->string('receiver_name');
            $t->string('receiver_city');
            $t->string('receiver_municipality');
            $t->foreignId('rider_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('created_by')->constrained('users');
            $t->enum('status', ['pending', 'assigned', 'in_transit', 'delivered'])->default('pending');
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
