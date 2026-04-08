<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidencia extends Model {
    protected $fillable = ['carga_id', 'user_id', 'tipo', 'descripcion', 'estado'];

    public function carga() {
        return $this->belongsTo(Carga::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
