<?php

namespace App\Imports;

use App\Models\Glosario;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GlosarioImport implements ToModel, WithHeadingRow, WithCustomCsvSettings
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    public function __construct()
    {
        Glosario::query()->delete();
    }

    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ';',
        ];
    }

    public function model(array $row)
    {
        return new Glosario([
            'letra'     => $row['letra'],
            'titulo'    => $row['titulo'],
            'contenido' => $row['contenido']
        ]);
    }

    /**
     * Tamaño del lote (opcional)
     */
    public function batchSize(): int
    {
        return 1000;
    }
    
    /**
     * Número de filas por chunk (opcional)
     */
    public function chunkSize(): int
    {
        return 1000;
    }

}

