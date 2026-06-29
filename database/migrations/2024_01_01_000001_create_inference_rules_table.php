<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inference_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->enum('hypothesis', ['fraud', 'suspicious', 'normal']);
            $table->json('conditions');
            $table->decimal('confidence_weight', 5, 2)->default(1.00);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inference_rules');
    }
};
