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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no')->unique();
            $table->foreignId('network_id')->constrained();
            $table->foreignId('customer_profile_id')->constrained('customer_profiles');
            $table->foreignId('agent_id')->constrained('agent_profiles');
            $table->enum('tx_type', ['Deposit', 'Withdrawal', 'Airtime', 'MB_Bundle']);
            $table->decimal('amount', 15, 2);
            $table->decimal('agent_commission', 10, 2)->default(0);
            $table->decimal('charges', 10, 2)->default(0);
            $table->string('status')->default('completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
