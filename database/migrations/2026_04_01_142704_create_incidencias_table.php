<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carga_id')->constrained('cargas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('tipo', ['carga_mal', 'carga_volcada', 'falta_algo', 'otro']);
            $table->text('descripcion');
            $table->enum('estado', ['abierta', 'revisada', 'resuelta'])->default('abierta');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('incidencias');
    }
};
