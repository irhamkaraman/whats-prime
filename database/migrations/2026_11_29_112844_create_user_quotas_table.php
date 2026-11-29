<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('max_devices')->default(1);
            $table->unsignedInteger('text_quota_total')->default(1000);
            $table->unsignedInteger('text_quota_remaining')->default(1000);
            $table->unsignedInteger('media_quota_total')->default(800);
            $table->unsignedInteger('media_quota_remaining')->default(800);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_quotas');
    }
};
