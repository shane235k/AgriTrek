<?php

namespace App\Exports;

use App\Models\Farmer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FarmersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $district;

    public function __construct($district = null)
    {
        $this->district = $district;
    }

    public function collection()
    {
        $query = Farmer::with('lands');
        if ($this->district) {
            $query->where('district', $this->district);
        }
        return $query->get();
    }

    public function headings(): array
    {
        return ['ID', 'Farmer Name', 'Phone', 'Aadhaar', 'Village', 'District', 'Total Land Area (Acres)'];
    }

    public function map($farmer): array
    {
        return [
            $farmer->id,
            $farmer->full_name,
            $farmer->phone,
            $farmer->aadhaar_number,
            $farmer->village,
            $farmer->district,
            $farmer->lands->sum('area_in_acres'),
        ];
    }
}
