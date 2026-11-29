<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('message_logs', function (Blueprint $table) {
            $table->foreignId('api_key_id')->nullable()->after('device_id')->constrained('api_keys')->nullOnDelete();
        });

        Schema::table('quota_transactions', function (Blueprint $table) {
            $table->foreignId('api_key_id')->nullable()->after('device_id')->constrained('api_keys')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('message_logs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('api_key_id');
        });

        Schema::table('quota_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('api_key_id');
        });
    }
};
