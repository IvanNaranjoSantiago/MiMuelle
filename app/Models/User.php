<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'tienda', 'activo'];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    // Relaciones
    public function cargas() {
        return $this->hasMany(Carga::class);
    }

    public function pizarra() {
        return $this->hasMany(Pizarra::class, 'colaborador_id');
    }

    // Helpers de rol
    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function isColaboradorMuelle(): bool {
        return $this->role === 'colaborador_muelle';
    }

    public function isTrabajadorTienda(): bool {
        return $this->role === 'trabajador_tienda';
    }
}
