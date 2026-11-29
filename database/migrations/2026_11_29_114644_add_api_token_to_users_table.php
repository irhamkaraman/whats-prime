<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('api_token_hash', 64)->nullable()->unique()->after('role');
            $table->string('api_token_prefix', 16)->nullable()->after('api_token_hash');
            $table->timestamp('api_token_last_used_at')->nullable()->after('api_token_prefix');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['api_token_hash']);
            $table->dropColumn(['api_token_hash', 'api_token_prefix', 'api_token_last_used_at']);
        });
    }
};
