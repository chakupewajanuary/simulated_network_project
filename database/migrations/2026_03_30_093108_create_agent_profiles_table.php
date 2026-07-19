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
        Schema::create('agent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('network_id')->constrained();
            $table ->string('account_phone_number')->unique();
            $table->string('agent_code')->unique(); // Till Number
            $table->string('tin');
            $table->string('business_license');
            $table->decimal('float_balance', 15, 2)->default(0);
            $table->decimal('commission_balance', 15, 2)->default(0);
            $table->string('password');

            // Strict Rule: One User can only have ONE Agent Profile per Network
            $table->unique(['user_id', 'network_id'], 'unique_agent_per_network');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_profiles');
    }
};
