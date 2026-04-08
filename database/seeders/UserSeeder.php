<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        // Admin
        DB::table('users')->insert([
            'name' => 'Iván Naranjo',
            'email' => 'ivan@mimuelle.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'tienda' => null,
            'activo' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Colaboradores de muelle
        $colaboradores = [
            ['Carlos Martínez López', 'carlos.martinez@mimuelle.com'],
            ['Pedro García Sánchez', 'pedro.garcia@mimuelle.com'],
            ['Luis Rodríguez Pérez', 'luis.rodriguez@mimuelle.com'],
            ['Miguel Fernández Torres', 'miguel.fernandez@mimuelle.com'],
            ['Antonio González Ruiz', 'antonio.gonzalez@mimuelle.com'],
            ['Javier López Díaz', 'javier.lopez@mimuelle.com'],
            ['Francisco Sánchez Moreno', 'francisco.sanchez@mimuelle.com'],
            ['David Pérez Jiménez', 'david.perez@mimuelle.com'],
            ['José Martín Hernández', 'jose.martin@mimuelle.com'],
            ['Alejandro Jiménez García', 'alejandro.jimenez@mimuelle.com'],
            ['Manuel Ruiz Romero', 'manuel.ruiz@mimuelle.com'],
            ['Roberto Díaz Alonso', 'roberto.diaz@mimuelle.com'],
            ['Fernando Moreno Gutiérrez', 'fernando.moreno@mimuelle.com'],
            ['Pablo Gutiérrez Vega', 'pablo.gutierrez@mimuelle.com'],
            ['Óscar Hernández Castro', 'oscar.hernandez@mimuelle.com'],
            ['Raúl Alonso Ramos', 'raul.alonso@mimuelle.com'],
            ['Sergio Castro Flores', 'sergio.castro@mimuelle.com'],
            ['Eduardo Ramos Molina', 'eduardo.ramos@mimuelle.com'],
            ['Rubén Flores Delgado', 'ruben.flores@mimuelle.com'],
            ['Adrián Molina Ortega', 'adrian.molina@mimuelle.com'],
        ];

        foreach ($colaboradores as [$nombre, $email]) {
            DB::table('users')->insert([
                'name' => $nombre,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'colaborador_muelle',
                'tienda' => null,
                'activo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Trabajadores de tienda (2 por tienda)
        $trabajadores = [
            ['Ana Torres García', 'ana.torres@mimuelle.com', 'Leganés'],
            ['Laura Sanz Medina', 'laura.sanz@mimuelle.com', 'Leganés'],
            ['María Romero Blanco', 'maria.romero@mimuelle.com', 'Xanadú'],
            ['Carmen Blanco Iglesias', 'carmen.blanco@mimuelle.com', 'Xanadú'],
            ['Isabel Serrano Cruz', 'isabel.serrano@mimuelle.com', 'Collado'],
            ['Pilar Cruz Ortiz', 'pilar.cruz@mimuelle.com', 'Collado'],
            ['Sandra Ortiz Navarro', 'sandra.ortiz@mimuelle.com', 'Alcorcón'],
            ['Patricia Navarro Rubio', 'patricia.navarro@mimuelle.com', 'Alcorcón'],
            ['Rosa Rubio Cano', 'rosa.rubio@mimuelle.com', 'Alcobendas'],
            ['Elena Cano Fuentes', 'elena.cano@mimuelle.com', 'Alcobendas'],
            ['Cristina Fuentes Peña', 'cristina.fuentes@mimuelle.com', 'San Sebastián de los Reyes'],
            ['Lucía Peña Mora', 'lucia.pena@mimuelle.com', 'San Sebastián de los Reyes'],
            ['Sofía Mora Silva', 'sofia.mora@mimuelle.com', 'Granada'],
            ['Nuria Silva Reyes', 'nuria.silva@mimuelle.com', 'Granada'],
            ['Irene Reyes Lara', 'irene.reyes@mimuelle.com', 'La Zenia'],
            ['Verónica Lara Polo', 'veronica.lara@mimuelle.com', 'La Zenia'],
            ['Beatriz Polo Vera', 'beatriz.polo@mimuelle.com', 'Huercal'],
            ['Miriam Vera Aguilar', 'miriam.vera@mimuelle.com', 'Huercal'],
            ['Rocío Aguilar Castillo', 'rocio.aguilar@mimuelle.com', 'Vícar'],
            ['Alicia Castillo Nieto', 'alicia.castillo@mimuelle.com', 'Vícar'],
        ];

        foreach ($trabajadores as [$nombre, $email, $tienda]) {
            DB::table('users')->insert([
                'name' => $nombre,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'trabajador_tienda',
                'tienda' => $tienda,
                'activo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
