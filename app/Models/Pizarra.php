<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pizarra extends Model {
    protected $table = 'pizarra';
    protected $fillable = [
        'colaborador_id', 'fecha', 'turno',
        'hora_inicio', 'hora_fin', 'tarea'
    ];

    public function colaborador() {
        return $this->belongsTo(User::class, 'colaborador_id');
    }
}
