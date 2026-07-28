<?php

namespace Database\Seeders;

use App\Models\Trucker;
use App\Models\Truck;
use App\Models\Client;
use App\Models\Province;
use App\Models\Package;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $trucker1 = Trucker::create([
            'Nombre' => 'Juan',
            'Celular' => '3001111111',
            'Poblacion' => 'Bogotá',
            'Salario' => 2000000,
        ]);

        $trucker2 = Trucker::create([
            'Nombre' => 'Pedro',
            'Celular' => '3002222222',
            'Poblacion' => 'Medellín',
            'Salario' => 2000000,
        ]);

        Truck::create([
            'placa' => 'ABC123',
            'cilindrada' => '2000cc',
            'modelo' => '2023',
            'trucker_id' => $trucker1->id,
        ]);

        Truck::create([
            'placa' => 'DEF456',
            'cilindrada' => '1800cc',
            'modelo' => '2024',
            'trucker_id' => $trucker2->id,
        ]);

        $client1 = Client::create([
            'name' => 'Ana',
            'direccion' => 'Calle 1',
            'celular' => '3101111111',
        ]);

        $client2 = Client::create([
            'name' => 'Luis',
            'direccion' => 'Calle 2',
            'celular' => '3102222222',
        ]);

        $province1 = Province::create([
            'name' => 'Bogotá',
            'departamento' => 'Cundinamarca',
        ]);

        $province2 = Province::create([
            'name' => 'Medellín',
            'departamento' => 'Antioquia',
        ]);

        Package::create([
            'descripcion' => 'Paquete 1',
            'direccion' => 'Dir 1',
            'trucker_id' => $trucker1->id,
            'client_id' => $client1->id,
            'province_id' => $province1->id,
        ]);

        Package::create([
            'descripcion' => 'Paquete 2',
            'direccion' => 'Dir 2',
            'trucker_id' => $trucker2->id,
            'client_id' => $client2->id,
            'province_id' => $province2->id,
        ]);
    }
}
