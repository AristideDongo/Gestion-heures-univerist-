<?php

namespace App\Exports;

use App\Models\User;
use App\Models\AppSetting;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GlobalActivitiesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return User::teachers()->get();
    }

    public function headings(): array
    {
        return [
            'Nom Complet',
            'Grade',
            'Statut',
            'Département',
            'Volume Validé (h)',
            'Heures Complémentaires (h)',
            'Seuil Statutaire (h)'
        ];
    }

    public function map($teacher): array
    {
        $threshold = (float) AppSetting::get('complimentary_hours_threshold', 192);
        
        return [
            $teacher->full_name,
            $teacher->grade,
            $teacher->status,
            $teacher->department,
            $teacher->total_validated_hours,
            $teacher->complimentary_hours,
            $threshold
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
