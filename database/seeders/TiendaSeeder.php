<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiendaSeeder extends Seeder {
    public function run(): void {
        $tiendas = [
            'Leganés', 'Xanadú', 'Collado', 'Alcorcón', 'Alcobendas',
            'San Sebastián de los Reyes', 'Granada', 'La Zenia', 'Huercal', 'Vícar'
        ];

        foreach ($tiendas as $tienda) {
            DB::table('tiendas')->insert([
                'nombre' => $tienda,
                'activa' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
