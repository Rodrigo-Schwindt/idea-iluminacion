<?php

namespace Database\Seeders;

use App\Models\Local;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LocalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
    {
        $locales = [
            [
                'nombre' => 'Tienda Central',
                'direccion' => 'Av. Principal 123, Lima',
                'latitud' => -12.046374,
                'longitud' => -77.042793,
                'telefono' => '+51 123 456 789',
                'tipo' => 'tienda'
            ],
            [
                'nombre' => 'Restaurante Gourmet',
                'direccion' => 'Calle Los Olivos 456, Miraflores',
                'latitud' => -12.120034,
                'longitud' => -77.030128,
                'telefono' => '+51 987 654 321',
                'tipo' => 'restaurante'
            ],
            [
                'nombre' => 'Sucursal Norte',
                'direccion' => 'Av. Universitaria 789, Los Olivos',
                'latitud' => -12.016242,
                'longitud' => -77.074444,
                'telefono' => '+51 456 123 789',
                'tipo' => 'tienda'
            ],
            [
                'nombre' => 'Oficina Administrativa',
                'direccion' => 'Calle Las Begonias 321, San Isidro',
                'latitud' => -12.098333,
                'longitud' => -77.036111,
                'telefono' => '+51 321 654 987',
                'tipo' => 'oficina'
            ],
            [
                'nombre' => 'Almacén Sur',
                'direccion' => 'Av. Pachacútec 987, Villa El Salvador',
                'latitud' => -12.191111,
                'longitud' => -76.966111,
                'telefono' => '+51 654 321 987',
                'tipo' => 'almacen'
            ]
        ];

        foreach ($locales as $local) {
            Local::create($local);
        }
    }
}
