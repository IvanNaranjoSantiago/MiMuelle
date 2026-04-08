<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pizarra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colaborador_id')->constrained('users')->cascadeOnDelete();
            $table->date('fecha');
            $table->enum('turno', ['manana', 'tarde']);
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('tarea', 200);
            $table->timestamps();

            $table->index(['fecha', 'turno']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('pizarra');
    }
};
