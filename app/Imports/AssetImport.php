<?php

namespace App\Imports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\ToModel;

class AssetImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
    return new Asset([
        'asset_code' => $row[0], // Kolom A di Excel
        'asset_name' => $row[1], // Kolom B
        'category'   => $row[2], // Kolom C
        'location'   => $row[3], // Kolom D
        'status'     => 'active',
    ]);
    }
}
