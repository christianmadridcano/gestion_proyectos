<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Proyecto;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $ana = User::create([
            'name' => 'Ana Pérez',
            'email' => 'ana@demo.cl',
            'password' => 'secret123', // se cifra solo
        ]);

        $luis = User::create([
            'name' => 'Luis Soto',
            'email' => 'luis@demo.cl',
            'password' => 'secret123', // se cifra solo
        ]);

        Proyecto::create([
            'nombre'       => 'Intranet Corporativa',
            'fecha_inicio' => '2025-07-01',
            'estado'       => 'En curso',
            'responsable'  => 'Ana Pérez',
            'monto'        => 15000000,
            'created_by'   => $ana->id,
        ]);

        Proyecto::create([
            'nombre'       => 'App Clientes',
            'fecha_inicio' => '2025-07-10',
            'estado'       => 'Planificado',
            'responsable'  => 'Luis Soto',
            'monto'        => 20000000,
            'created_by'   => $luis->id,
        ]);
    }
}
