<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_counters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained();
            $table->date('business_date');
            $table->unsignedInteger('last_number')->default(0);

            $table->unique(['umkm_id', 'business_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_counters');
    }
};
