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
       Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('user_name')->nullable();        // snapshot, survives account deletion
            $t->string('action', 50);
            $t->string('subject_type', 50)->nullable(); // Order, User, Delivery, Role
            $t->unsignedBigInteger('subject_id')->nullable();
            $t->string('subject_label')->nullable();    // e.g. SHP-AB12CD34, kept even if the record is deleted
            $t->json('old_values')->nullable();
            $t->json('new_values')->nullable();
            $t->string('description')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->string('source', 10)->default('web');   // web | api | system
            $t->timestamp('created_at');

            $t->index(['subject_type', 'subject_id']);
            $t->index('action');
            $t->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
