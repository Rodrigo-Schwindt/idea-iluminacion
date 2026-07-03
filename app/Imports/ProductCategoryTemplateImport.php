<?php

namespace App\Imports;

use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductCategoryTemplateImport implements ToModel, WithHeadingRow, WithCustomCsvSettings
{
    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ';',
        ];
    }

    public function model(array $row)
    {
        if (empty($row['id'])) {
            return null;
        }

        $category = ProductCategory::find($row['id']);

        if ($category && isset($row['template']) && in_array((int) $row['template'], [1, 2, 3, 4, 5])) {
            $category->template = (int) $row['template'];
            $category->save();
        }

        return null;
    }
}
