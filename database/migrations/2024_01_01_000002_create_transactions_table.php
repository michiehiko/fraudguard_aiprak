<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('location', 200);
            $table->string('device_id', 100);
            $table->time('time_of_transaction');
            $table->enum('account_history', ['normal', 'suspicious', 'new']);
            $table->enum('transaction_type', ['transfer', 'withdrawal', 'payment']);
            $table->enum('status', ['fraud', 'suspicious', 'normal'])->nullable();
            $table->decimal('confidence_score', 5, 2)->nullable();
            $table->timestamp('analyzed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
