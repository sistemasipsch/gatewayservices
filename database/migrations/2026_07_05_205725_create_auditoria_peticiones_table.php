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
        Schema::create('auditoria_peticiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_api_id')->nullable()->constrained('clientes_api')->nullOnDelete();
            $table->string('metodo', 10);
            $table->string('endpoint');
            $table->integer('codigo_respuesta');
            $table->integer('tiempo_respuesta_ms');
            $table->string('direccion_ip', 45);
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditoria_peticiones');
    }
};
