<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#1e293b}
    .header {
        text-align: center;
        border-bottom: 3px double #1b6b6f;
        padding-bottom: 10px;
        margin-bottom: 14px;
        color: #000000;
    }

    .header .foundation {
        font-size: 10px;
        font-weight: bold;
        margin: 0 0 3px;
        color: #000000;
    }

    .header h1 {
        font-size: 16px;
        font-weight: bold;
        margin: 0 0 4px;
        color: #000000;
    }

    .header p {
        margin: 0;
        font-size: 9px;
        line-height: 1.5;
        color: #000000;
    }

    .report-title {
        text-align: center;
        font-size: 12px;
        font-weight: bold;
        color: #000000;
        margin: 14px 0 18px;
    }
    h2{font-size:12px;margin:18px 0 8px;color:#1b6b6f}
    table{width:100%;border-collapse:collapse;margin-bottom:10px}th,td{border:1px solid #cbd5e1;padding:6px;text-align:left;vertical-align:top}th{background:#f1f5f9}
    .signature{margin-top:40px;text-align:right}.signature div{margin-top:55px}
</style>
</head>
<body>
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

<div class="report-title">
    LAPORAN PERKEMBANGAN SISWA
</div>
<h2>Identitas Siswa</h2>
<table><tr><th>Nama</th><td>{{ $student->name }}</td><th>NIS</th><td>{{ $student->nis }}</td></tr><tr><th>NISN</th><td>{{ $student->nisn }}</td><th>Kelas</th><td>{{ $student->schoolClass?->name ?? '-' }}</td></tr><tr><th>Jenis Kelamin</th><td colspan="3">{{ $student->gender==='L'?'Laki-laki':'Perempuan' }}</td></tr></table>
<h2>Catatan Kedisiplinan</h2>
<table><thead><tr><th>Tanggal</th><th>Kategori</th><th>Catatan</th><th>Status</th></tr></thead><tbody>
@forelse($student->disciplineRecords as $item)<tr><td>{{ $item->incident_date?->format('d/m/Y') }}</td><td>{{ $item->category?->name ?? '-' }}</td><td>{{ $item->description }}</td><td>{{ $item->status }}</td></tr>@empty<tr><td colspan="4">Belum ada catatan.</td></tr>@endforelse
</tbody></table>
<h2>Prestasi</h2>
<table><thead><tr><th>Tanggal</th><th>Kategori</th><th>Bidang</th><th>Tingkat</th><th>Penghargaan</th></tr></thead><tbody>
@forelse($student->achievements as $item)<tr><td>{{ $item->achievement_date?->format('d/m/Y') }}</td><td>{{ $item->category?->name ?? '-' }}</td><td>{{ $item->field }}</td><td>{{ $item->level }}</td><td>{{ $item->award }}</td></tr>@empty<tr><td colspan="5">Belum ada prestasi.</td></tr>@endforelse
</tbody></table>
<h2>Perilaku Positif</h2>
<table><thead><tr><th>Tanggal</th><th>Kategori</th><th>Catatan</th></tr></thead><tbody>
@forelse($student->positiveBehaviors as $item)<tr><td>{{ $item->behavior_date?->format('d/m/Y') }}</td><td>{{ $item->category?->name ?? '-' }}</td><td>{{ $item->description }}</td></tr>@empty<tr><td colspan="3">Belum ada catatan.</td></tr>@endforelse
</tbody></table>
<div class="signature">Surabaya, {{ now()->translatedFormat('d F Y') }}<br>Mengetahui,<div>_________________________<br>Wali Kelas</div></div>
</body></html>
