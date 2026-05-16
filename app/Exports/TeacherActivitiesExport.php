<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeacherActivitiesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $teacher;

    public function __construct(User $teacher)
    {
        $this->teacher = $teacher;
    }

    public function collection()
    {
        return $this->teacher->activities()
            ->with(['resource.sequence.course'])
            ->where('status', 'validated')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Cours',
            'Séquence',
            'Type de Ressource',
            'Niveau',
            'Type (MàJ)',
            'Volume Horaire (h)',
            'Date de Validation'
        ];
    }

    public function map($activity): array
    {
        return [
            $activity->resource->sequence->course->title,
            $activity->resource->sequence->title,
            ucfirst($activity->resource->type),
            $activity->resource->complexity_level,
            $activity->resource->is_update ? 'Mise à jour' : 'Création',
            $activity->hours,
            $activity->updated_at->format('d/m/Y')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
