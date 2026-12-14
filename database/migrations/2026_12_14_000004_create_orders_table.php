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
            $table->char('ulid', 26)->unique();
            $table->foreignId('umkm_id')->constrained();
            $table->char('guest_token', 36)->index();
            $table->string('customer_name')->nullable();
            $table->date('business_date');
            $table->string('payment_code', 8);
            $table->string('status', 24);
            $table->unsignedInteger('queue_number')->nullable();
            $table->unsignedInteger('total');
            $table->string('note')->nullable();
            $table->timestamp('placed_at');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->string('cancelled_by')->nullable(); // customer, staff, system
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['umkm_id', 'business_date', 'payment_code']);
            $table->unique(['umkm_id', 'business_date', 'queue_number']);
            $table->index(['umkm_id', 'status', 'business_date']);
            $table->index(['guest_token', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
