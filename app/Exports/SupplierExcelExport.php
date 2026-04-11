<?php

namespace App\Exports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SupplierExcelExport implements FromCollection, WithHeadings
{
    protected $supplierId;

    public function __construct($id)
    {
        $this->supplierId = $id;
    }

    public function collection()
    {
        $data_supplier = Supplier::find($this->supplierId);

        return collect([
            [
                'supplier'     => $data_supplier->name ?? '',
                'layup'        => 'ABC',
                'layer_order'  => 1,
                'thickness'    => 1,
                'width'        => 1,
                'angle'        => 1,
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'supplier',
            'layup',
            'layer_order',
            'thickness',
            'width',
            'angle',
        ];
    }
}