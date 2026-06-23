<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PartListExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['S/N', 'P/N', 'Material Name', 'Dimension', 'Qty', 'R/N'];
    }

    public function map($item): array
    {
        $dimension = '-';
        if ($item->dimension_type === 'THK') {
            $dimension = "{$item->thickness} x {$item->width} x {$item->length}";
        } elseif ($item->dimension_type === 'Ø') {
            $dimension = "Ø {$item->diameter}";
        }

        return [
            $item->serial_number,
            $item->p_n ?? '-',
            $item->material_name,
            $dimension,
            $item->qty,
            $item->rack_no
        ];
    }
}