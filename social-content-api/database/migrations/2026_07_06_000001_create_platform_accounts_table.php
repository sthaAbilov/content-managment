<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_accounts', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('platform'); // tiktok | youtube | instagram | facebook
            $table->string('account_id');
            $table->string('account_name');
            $table->string('avatar_url')->nullable();
            $table->text('access_token');            // encrypted cast
            $table->text('refresh_token')->nullable(); // encrypted cast
            $table->timestamp('token_expires_at')->nullable();
            $table->timestamp('refresh_token_expires_at')->nullable(); // TikTok rotating refresh tokens expire too
            $table->json('scopes')->nullable();
            $table->string('timezone')->default('UTC');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamp('last_refresh_failed_at')->nullable();
            $table->timestamp('expiry_notified_at')->nullable(); // throttles reconnect nags
            $table->timestamps();

            $table->unique(['user_id', 'platform', 'account_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_accounts');
    }
};
