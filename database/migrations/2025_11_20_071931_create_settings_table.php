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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('system_name');
            $table->string('orginization_name');

            $table->foreignId('timezone_id')->constrained('timezones');
            $table->foreignId('date_format_id')->constrained('date_formats');
            $table->foreignId('language_id')->constrained('languages');

            $table->boolean('email_notify')->default(false);
            $table->boolean('push_notify')->default(false);
            $table->boolean('request_approval_alert')->default(false);
            $table->boolean('stock_alert')->default(false);
            $table->boolean('system_update')->default(false);
            $table->integer('session_timeout');
            $table->integer('password_expiry');
            $table->integer('max_login_attempts');
            $table->string('smtp_host')->nullable();
            $table->integer('smtp_port')->nullable();
            $table->string('smtp_username')->nullable();
            $table->boolean('use_ssl_tls')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
