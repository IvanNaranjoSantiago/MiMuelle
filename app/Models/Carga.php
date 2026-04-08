<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carga extends Model {
    protected $fillable = [
        'tienda_id', 'user_id', 'hora_necesaria',
        'tipo_pedido', 'estado', 'fecha', 'observaciones'
    ];

    public function tienda() {
        return $this->belongsTo(Tienda::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function incidencias() {
        return $this->hasMany(Incidencia::class);
    }
}
