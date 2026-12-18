<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromQuery, WithHeadings, WithMapping
{
    // Menyimpan query siswa yang dikirim dari StudentController
    private EloquentBuilder $query;

    public function __construct(EloquentBuilder $query)
    {
        $this->query = $query;
    }

    // Mengembalikan query untuk proses ekspor Excel
    public function query(): QueryBuilder|EloquentBuilder|Relation
    {
        return $this->query;
    }

    // Judul kolom Excel
    public function headings(): array
    {
        return [
            'NISN',
            'NIS',
            'Jenis Kelamin',
            'Nama',
            'Kelas',
            'Status',
        ];
    }

    // Mengatur data setiap baris Excel
    public function map($student): array
    {
        return [
            $student->nisn,
            $student->nis,
            $student->gender,
            $student->name,
            $student->schoolClass?->name,
            $student->is_active ? 'Aktif' : 'Arsip',
        ];
    }
}