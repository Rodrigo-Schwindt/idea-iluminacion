<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProvinciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provincias = [
            [
                'nombre' => 'Buenos Aires',
                'codigo' => 'BA',
                'latitud' => -34.603722,
                'longitud' => -58.381592,
                'capital' => 'La Plata',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Catamarca',
                'codigo' => 'CA',
                'latitud' => -28.469580,
                'longitud' => -65.779240,
                'capital' => 'San Fernando del Valle de Catamarca',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Chaco',
                'codigo' => 'CH',
                'latitud' => -27.451180,
                'longitud' => -58.986622,
                'capital' => 'Resistencia',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Chubut',
                'codigo' => 'CT',
                'latitud' => -43.249100,
                'longitud' => -65.305054,
                'capital' => 'Rawson',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Córdoba',
                'codigo' => 'CB',
                'latitud' => -31.420083,
                'longitud' => -64.188776,
                'capital' => 'Córdoba',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Corrientes',
                'codigo' => 'CR',
                'latitud' => -27.467840,
                'longitud' => -58.834400,
                'capital' => 'Corrientes',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Entre Ríos',
                'codigo' => 'ER',
                'latitud' => -31.744384,
                'longitud' => -60.517529,
                'capital' => 'Paraná',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Formosa',
                'codigo' => 'FO',
                'latitud' => -26.184890,
                'longitud' => -58.173130,
                'capital' => 'Formosa',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Jujuy',
                'codigo' => 'JY',
                'latitud' => -24.185556,
                'longitud' => -65.299438,
                'capital' => 'San Salvador de Jujuy',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'La Pampa',
                'codigo' => 'LP',
                'latitud' => -36.616669,
                'longitud' => -64.283333,
                'capital' => 'Santa Rosa',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'La Rioja',
                'codigo' => 'LR',
                'latitud' => -29.413059,
                'longitud' => -66.855835,
                'capital' => 'La Rioja',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Mendoza',
                'codigo' => 'MZ',
                'latitud' => -32.890838,
                'longitud' => -68.827171,
                'capital' => 'Mendoza',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Misiones',
                'codigo' => 'MI',
                'latitud' => -27.366667,
                'longitud' => -55.900002,
                'capital' => 'Posadas',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Neuquén',
                'codigo' => 'NQ',
                'latitud' => -38.951678,
                'longitud' => -68.059189,
                'capital' => 'Neuquén',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Río Negro',
                'codigo' => 'RN',
                'latitud' => -39.033333,
                'longitud' => -67.583336,
                'capital' => 'Viedma',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Salta',
                'codigo' => 'SA',
                'latitud' => -24.782932,
                'longitud' => -65.412155,
                'capital' => 'Salta',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'San Juan',
                'codigo' => 'SJ',
                'latitud' => -31.537500,
                'longitud' => -68.536385,
                'capital' => 'San Juan',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'San Luis',
                'codigo' => 'SL',
                'latitud' => -33.299999,
                'longitud' => -66.349998,
                'capital' => 'San Luis',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Santa Cruz',
                'codigo' => 'SC',
                'latitud' => -51.623280,
                'longitud' => -69.216827,
                'capital' => 'Río Gallegos',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Santa Fe',
                'codigo' => 'SF',
                'latitud' => -31.633331,
                'longitud' => -60.700001,
                'capital' => 'Santa Fe',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Santiago del Estero',
                'codigo' => 'SE',
                'latitud' => -27.795110,
                'longitud' => -64.261490,
                'capital' => 'Santiago del Estero',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Tierra del Fuego',
                'codigo' => 'TF',
                'latitud' => -54.801910,
                'longitud' => -68.302951,
                'capital' => 'Ushuaia',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Tucumán',
                'codigo' => 'TU',
                'latitud' => -26.808285,
                'longitud' => -65.217590,
                'capital' => 'San Miguel de Tucumán',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('provincias')->insert($provincias);
    }
}
