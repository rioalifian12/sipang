<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $rowNumber = 0;

    public function collection()
    {
        return Item::all();
    }

    public function headings(): array
    {
        return [
            'no',
            'item_name',
            'brand',
            'item_code',
            'category_name',
            'category_id',
            'condition',
            'status',
        ];
    }

    public function map($item): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $item->item_name,
            $item->brand,
            $item->item_code,
            $item->category->category_name,
            $item->category_id,
            $item->condition,
            $item->status,
        ];
    }

}
