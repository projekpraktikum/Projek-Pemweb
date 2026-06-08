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
        // =========================================
        // TABEL USERS
        // =========================================
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Nama pengguna
            $table->string('nama');

            // NISN unik
            $table->string('nisn')->unique();

            // Password login
            $table->string('password');

            // Status sudah voting atau belum
            $table->boolean('sudah_voting')->default(false);

            // Token login Laravel
            $table->rememberToken();

            // created_at & updated_at
            $table->timestamps();
        });

        // =========================================
        // TABEL RESET PASSWORD
        // =========================================
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('nisn')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // =========================================
        // TABEL SESSION
        // =========================================
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();

            $table->foreignId('user_id')
                  ->nullable()
                  ->index();

            $table->string('ip_address', 45)->nullable();

            $table->text('user_agent')->nullable();

            $table->longText('payload');

            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};