<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tienda extends Model {
    protected $fillable = ['nombre', 'activa'];

    public function cargas() {
        return $this->hasMany(Carga::class);
    }
}
