
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 8.5px;
        color: #1e293b;
    }

    .header {
        text-align: center;
        border-bottom: 3px double #1b6b6f;
        padding-bottom: 10px;
        margin-bottom: 14px;
        color: #000000;
    }

    .header .foundation {
        font-size: 8.5px;
        font-weight: bold;
        margin: 0 0 3px;
        color: #000000;
    }

    .header h1 {
        font-size: 15px;
        font-weight: bold;
        margin: 0 0 4px;
        color: #000000;
    }

    .header p {
        font-size: 8px;
        line-height: 1.5;
        margin: 0;
        color: #000000;
    }

    .report-title {
        text-align: center;
        font-size: 10px;
        font-weight: bold;
        color: #000000;
        margin: 12px 0 15px;
    }

    h2 {
        font-size: 11px;
        color: #1b6b6f;
        margin: 16px 0 7px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    th, td {
        border: 1px solid #cbd5e1;
        padding: 5px;
        text-align: left;
        vertical-align: top;
    }

    th {
        background: #f1f5f9;
    }

    .student-name {
        font-weight: bold;
        margin: 8px 0 5px;
    }

    .empty-row {
        text-align: center;
        color: #64748b;
        padding: 9px;
    }
</style>
</head>

<body>

{{-- KOP SURAT --}}
<div class="header">
    <p class="foundation">
        YAYASAN PENDIDIKAN ISLAM UTSMAN BIN AFFAN SURABAYA
    </p>

    <h1>SDIT UTSMAN BIN AFFAN SURABAYA</h1>

    <p>
        Jl. Lakarsantri No.29-35, Lakarsantri, Kec. Lakarsantri,
        Surabaya, Jawa Timur 60211
    </p>

    <p>
        Telp: (031) 8785-4321 |
        Email: info@sdit-utsman.sch.id |
        NPSN: 20533418
    </p>
</div>

{{-- JUDUL LAPORAN --}}
<div class="report-title">
    REKAP PERKEMBANGAN SISWA KELAS
    {{ $schoolClass->name }}
    · T.A. {{ $schoolClass->academicYear?->name }}
</div>

{{-- REKAP DATA SISWA --}}
<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>NIS</th>
            <th>NISN</th>
            <th>Nama Siswa</th>
            <th>Jenis Kelamin</th>
            <th>Catatan Kedisiplinan</th>
            <th>Prestasi</th>
            <th>Perilaku Positif</th>
        </tr>
    </thead>

    <tbody>
        @forelse($schoolClass->students as $i => $student)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $student->nis }}</td>
                <td>{{ $student->nisn }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->gender }}</td>
                <td>{{ $student->disciplineRecords->count() }}</td>
                <td>{{ $student->achievements->count() }}</td>
                <td>{{ $student->positiveBehaviors->count() }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="empty-row">
                    Belum ada siswa pada kelas ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- A. CATATAN KEDISIPLINAN --}}
<h2>Catatan Kedisiplinan</h2>

@php
    $hasDisciplineRecords = $schoolClass->students->contains(
        fn ($student) => $student->disciplineRecords->isNotEmpty()
    );
@endphp

@if($hasDisciplineRecords)

    @foreach($schoolClass->students as $student)

        @if($student->disciplineRecords->isNotEmpty())

            <div class="student-name">
                {{ $student->name }}
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($student->disciplineRecords as $record)
                        <tr>
                            <td>
                                {{ $record->incident_date?->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $record->category?->name ?? '-' }}
                            </td>
                            <td>{{ $record->description }}</td>
                            <td>{{ $record->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif

    @endforeach

@else

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td colspan="4" class="empty-row">
                    Belum ada catatan kedisiplinan pada kelas ini.
                </td>
            </tr>
        </tbody>
    </table>

@endif

{{-- B. PRESTASI SISWA --}}
<h2>Prestasi Siswa</h2>

@php
    $hasAchievements = $schoolClass->students->contains(
        fn ($student) => $student->achievements->isNotEmpty()
    );
@endphp

<table>
    <thead>
        <tr>
            <th>Siswa</th>
            <th>Kategori</th>
            <th>Bidang</th>
            <th>Tingkat</th>
            <th>Penghargaan</th>
        </tr>
    </thead>

    <tbody>
        @if($hasAchievements)

            @foreach($schoolClass->students as $student)

                @foreach($student->achievements as $achievement)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $achievement->competition_name }}</td>
                        <td>{{ $achievement->field }}</td>
                        <td>{{ $achievement->level }}</td>
                        <td>{{ $achievement->award }}</td>
                    </tr>
                @endforeach

            @endforeach

        @else

            <tr>
                <td colspan="5" class="empty-row">
                    Belum ada catatan prestasi pada kelas ini.
                </td>
            </tr>

        @endif
    </tbody>
</table>

{{-- C. PERILAKU POSITIF SISWA --}}
<h2>Perilaku Positif Siswa</h2>

@php
    $hasPositiveBehaviors = $schoolClass->students->contains(
        fn ($student) => $student->positiveBehaviors->isNotEmpty()
    );
@endphp

@if($hasPositiveBehaviors)

    @foreach($schoolClass->students as $student)

        @if($student->positiveBehaviors->isNotEmpty())

            <div class="student-name">
                {{ $student->name }}
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Catatan Perilaku</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($student->positiveBehaviors as $behavior)
                        <tr>
                            <td>
                                {{ $behavior->behavior_date?->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $behavior->category?->name ?? '-' }}
                            </td>
                            <td>{{ $behavior->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif

    @endforeach

@else

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Catatan Perilaku</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td colspan="3" class="empty-row">
                    Belum ada catatan perilaku positif pada kelas ini.
                </td>
            </tr>
        </tbody>
    </table>

@endif

</body>
</html>
