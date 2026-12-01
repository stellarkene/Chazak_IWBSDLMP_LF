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
        Schema::create('deliveries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('rider_id')->constrained('users');
            $t->json('scanned_payload');          // exactly what the app sent
            $t->timestamp('scanned_at');          // device time
            $t->string('signature_path')->nullable();
            $t->timestamp('signed_at')->nullable();
            $t->enum('status', ['scanned', 'signed'])->default('scanned');
            $t->timestamps();                     // created_at = server time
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
