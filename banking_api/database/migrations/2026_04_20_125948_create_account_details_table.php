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
        Schema::create('account_details', function (Blueprint $table) {
            $table->id();
            // Add user id as a foreign key
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('checkings_account_balance', 15, 2)->default(0);
            $table->decimal('savings_account_balance', 15, 2)->default(0);
            $table->string('account_number')->unique();
            $table->string('routing_number')->unique();
            $table->string('swift_code')->unique();
            $table->string('iban')->unique();
            $table->string('transaction_pin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_details');
    }
};
