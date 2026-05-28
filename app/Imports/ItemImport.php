<?php

namespace App\Imports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ItemImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Item([
            'category_id' => $row['category_id'],
            'item_name' => $row['item_name'],
            'brand' => $row['brand'],
            'item_code' => $row['item_code'],
            'condition' => $row['condition'],
            'status' => $row['status'],
        ]);
    }
}
