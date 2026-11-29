<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quota_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('message_log_id')->nullable()->constrained()->nullOnDelete();
            $table->string('quota_type', 16);
            $table->string('transaction_type', 32);
            $table->integer('amount');
            $table->unsignedInteger('balance_after');
            $table->string('description', 255);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'quota_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quota_transactions');
    }
};
