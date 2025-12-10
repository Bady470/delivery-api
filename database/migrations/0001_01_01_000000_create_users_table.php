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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(); // nombre de usuario genérico
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'operador', 'camionero', 'cliente'])->default('cliente');

            // Campos adicionales solo para camioneros
            $table->string('doc', 20)->nullable();           // número de documento
            $table->string('nombre', 50)->nullable();        // nombre
            $table->string('apellido', 50)->nullable();      // apellido
            $table->date('fecha_nac')->nullable();           // fecha de nacimiento
            $table->string('licencia', 20)->nullable();      // licencia de conducción
            $table->string('telefono', 20)->nullable();      // teléfono
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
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
