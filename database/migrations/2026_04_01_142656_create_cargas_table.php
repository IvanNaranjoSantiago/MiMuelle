<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tienda_id')->constrained('tiendas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->time('hora_necesaria');
            $table->enum('tipo_pedido', ['pedido_p', 'pedido_normal'])->default('pedido_normal');
            $table->enum('estado', ['pendiente', 'en_proceso', 'completada', 'con_incidencia'])->default('pendiente');
            $table->date('fecha');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cargas');
    }
};
