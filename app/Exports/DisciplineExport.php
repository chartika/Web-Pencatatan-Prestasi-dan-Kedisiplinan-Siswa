<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DisciplineExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(private Builder $query)
    {
    }

    // Mengembalikan query data pelanggaran beserta relasinya
    public function query(): Builder
    {
        return $this->query->with([
            'student.schoolClass',
            'category',
            'recorder',
        ]);
    }

    public function headings(): array
    {
        return [
            'Tanggal Pencatatan',
            'NISN',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Kategori',
            'Tingkat',
            'Deskripsi',
            'Penginput',
            'Catatan Pembinaan',
            'Tindak Lanjut',
            'Status',
        ];
    }

    public function map($record): array
    {
        return [
            $record->incident_date?->format('Y-m-d H:i:s'),
            $record->student?->nisn,
            $record->student?->nis,
            $record->student?->name,
            $record->class_name_snapshot,
            $record->category?->name,
            $record->severity,
            $record->description,
            $record->recorder?->name,
            $record->counseling_notes,
            $record->follow_up_action,
            $record->status,
        ];
    }
}