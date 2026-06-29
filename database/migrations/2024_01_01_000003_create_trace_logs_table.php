<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trace_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->enum('hypothesis_tested', ['fraud', 'suspicious', 'normal']);
            $table->foreignId('rule_id')->nullable()->constrained('inference_rules')->nullOnDelete();
            $table->string('rule_name', 150);
            $table->json('conditions_evaluated');
            $table->boolean('rule_matched')->default(false);
            $table->tinyInteger('order_checked')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trace_logs');
    }
};
