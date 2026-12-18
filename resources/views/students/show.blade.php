@extends('layouts.app')
@section('title', 'Profil Siswa')
@section('page-title', 'Profil Siswa')
@section('page-description', 'Informasi identitas dan catatan perkembangan siswa.')
@section('page-actions')
    @if(in_array(auth()->user()->role, ['it_admin','wali_kelas'], true) && auth()->user()->canViewStudent($student))
        <a class="btn btn-primary" href="{{ route('students.edit', $student) }}">Edit Data</a>
    @endif
@endsection
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">{{ $student->name }}</h2><p class="panel-subtitle">Profil siswa · {{ $student->schoolClass?->name ?? 'Belum ada kelas' }}</p></div><span class="badge {{ $student->is_active ? 'badge-success' : 'badge-warning' }}">{{ $student->is_active ? 'Aktif' : 'Arsip' }}</span></div>
    <div class="panel-body">
        <div class="detail-list">
            <div class="detail-item"><small>NISN</small><strong>{{ $student->nisn }}</strong></div>
            <div class="detail-item"><small>NIS</small><strong>{{ $student->nis }}</strong></div>
            <div class="detail-item"><small>Jenis Kelamin</small><strong>{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</strong></div>
            <div class="detail-item"><small>Kelas Saat Ini</small><strong>{{ $student->schoolClass?->name ?? 'Belum ditetapkan' }}</strong></div>
        </div>
    </div>
</div>
<div class="two-column">
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Riwayat Kedisiplinan</h2></div></div>
        <div class="panel-body record-list">
            @forelse($student->disciplineRecords->sortByDesc('incident_date') as $record)
                <div class="record-item"><strong>{{ $record->category?->name ?? 'Catatan kedisiplinan' }}</strong><p>{{ $record->description }}</p><div class="record-meta"><span>{{ $record->incident_date?->format('d M Y') }}</span><span>{{ $record->severity }}</span><span>{{ $record->status }}</span></div></div>
            @empty <div class="empty-state">Belum ada catatan kedisiplinan.</div> @endforelse
        </div>
    </section>
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Prestasi Siswa</h2></div></div>
        <div class="panel-body record-list">
            @forelse($student->achievements as $achievement)
                <div class="record-item"><strong>{{ $achievement->competition_name }}</strong><p>{{ $achievement->award }} · {{ $achievement->level }}</p><div class="record-meta"><span>{{ $achievement->field }}</span><span>{{ $achievement->achievement_date?->format('d M Y') }}</span></div></div>
            @empty <div class="empty-state">Belum ada data prestasi.</div> @endforelse
        </div>
    </section>
</div>
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Riwayat Kelas</h2><p class="panel-subtitle">Riwayat penempatan kelas lintas tahun ajaran.</p></div></div>
    <div class="panel-body record-list">
        @forelse($student->enrollments->sortByDesc('start_date') as $item)
            <div class="record-item"><strong>{{ $item->schoolClass?->name }}</strong><div class="record-meta"><span>T.A. {{ $item->academicYear?->name }}</span><span>{{ $item->start_date?->format('d M Y') ?? 'Tanggal belum diisi' }}</span><span>{{ $item->end_date?->format('d M Y') ?? 'Berjalan' }}</span></div></div>
        @empty <div class="empty-state">Riwayat kelas belum tersedia.</div> @endforelse
    </div>
</div>

<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Catatan Perilaku Positif</h2></div></div>
    <div class="panel-body record-list">
        @forelse($student->positiveBehaviors->sortByDesc('behavior_date') as $record)
            <div class="record-item"><strong>{{ $record->category?->name ?? 'Catatan perilaku positif' }}</strong><p>{{ $record->description }}</p><div class="record-meta"><span>{{ $record->behavior_date?->format('d M Y') }}</span><span>Dicatat oleh {{ $record->recorder?->name }}</span></div></div>
        @empty <div class="empty-state">Belum ada catatan perilaku positif.</div> @endforelse
    </div>
</div>
@endsection
