<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_logs', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->string('direction', 16);
            $table->string('message_type', 16);
            $table->string('chat_id', 64);
            $table->text('body')->nullable();
            $table->string('media_url', 1000)->nullable();
            $table->string('media_filename', 255)->nullable();
            $table->string('waha_message_id', 128)->nullable()->index();
            $table->string('status', 24)->index();
            $table->unsignedSmallInteger('quota_charged')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at', 'id']);
            $table->index(['device_id', 'direction', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_logs');
    }
};
