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
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('network_id')->constrained();
            $table->string('account_phone_number')->unique();
            $table->decimal('mpesa_balance', 15, 2)->default(0);
            $table->decimal('airtime_balance', 15, 2)->default(0);
            $table->integer('data_mb')->default(0);
            $table->enum('status', ['Active', 'Suspended'])->default('Active');
            $table->string('password');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_profiles');
    }
};
