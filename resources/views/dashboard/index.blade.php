@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan informasi kesiswaan SDIT Utsman Bin Affan Surabaya.')
@section('content')
<div class="dashboard-welcome">
    <div class="eyebrow">Sistem Informasi Kesiswaan</div>
    <h1>Assalamu’alaikum, {{ auth()->user()->name }}</h1>
    <p>Selamat datang di sistem informasi kesiswaan. Kelola data siswa, kedisiplinan, perilaku positif, dan prestasi sesuai hak akses akun Anda.</p>
</div>

<div class="dashboard-grid">
    <div class="metric-card"><div class="metric-label">Siswa dalam Cakupan</div><strong class="metric-value">{{ number_format($totalStudents) }}</strong><div class="metric-foot">Data siswa aktif</div></div>
    @unless($isPiket)
        <div class="metric-card"><div class="metric-label">Prestasi Siswa</div><strong class="metric-value">{{ number_format($totalAchievements) }}</strong><div class="metric-foot">Prestasi yang tercatat</div></div>
        <div class="metric-card"><div class="metric-label">Perilaku Positif</div><strong class="metric-value">{{ number_format($totalPositive) }}</strong><div class="metric-foot">Catatan perilaku positif</div></div>
    @endunless
</div>

<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Akses Cepat</h2><p class="panel-subtitle">Pintasan ke menu yang sering digunakan.</p></div></div>
    <div class="panel-body">
        <div class="quick-links">
            @unless($isPiket)
                <a class="quick-link" href="{{ route('students.index') }}"><span class="quick-icon">♙</span><span><strong>Data Siswa</strong><small>Informasi dan profil siswa</small></span></a>
            @endunless
            <a class="quick-link" href="{{ route('discipline.index') }}"><span class="quick-icon">▤</span><span><strong>Kedisiplinan</strong><small>Catatan perilaku siswa</small></span></a>
            @unless($isPiket)
                <a class="quick-link" href="{{ route('achievements.index') }}"><span class="quick-icon">🏆</span><span><strong>Prestasi</strong><small>Akademik dan nonakademik</small></span></a>
                <a class="quick-link" href="{{ route('positive-behaviors.index') }}"><span class="quick-icon">✦</span><span><strong>Perilaku Positif</strong><small>Catatan perkembangan positif</small></span></a>
                <a class="quick-link" href="{{ route('student-history.index') }}"><span class="quick-icon">◷</span><span><strong>Riwayat Perkembangan</strong><small>Linimasa aktivitas siswa</small></span></a>
                <a class="quick-link" href="{{ route('reports.index') }}"><span class="quick-icon">▧</span><span><strong>Laporan</strong><small>Rekap perkembangan siswa</small></span></a>
            @endunless
        </div>
    </div>
</div>

<div class="two-column">
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Catatan Kedisiplinan Terbaru</h2><p class="panel-subtitle">Aktivitas siswa dalam cakupan akun ini.</p></div><a class="btn btn-secondary btn-small" href="{{ route('discipline.index') }}">Lihat Semua</a></div>
        <div class="panel-body">
            @forelse($recentDiscipline as $record)
                <div class="record-item">
                    <strong>{{ $record->student?->name ?? 'Siswa' }} <span class="badge">{{ $record->category?->name ?? 'Tanpa kategori' }}</span></strong>
                    <p>{{ \Illuminate\Support\Str::limit($record->description, 140) }}</p>
                    <div class="record-meta"><span>{{ $record->incident_date?->format('d M Y, H:i') }}</span><span>Dicatat oleh {{ $record->recorder?->name }}</span><span>{{ $record->status }}</span></div>
                </div>
            @empty
                <div class="empty-state"><strong>Belum ada catatan</strong>Catatan kedisiplinan akan tampil di sini setelah tersimpan.</div>
            @endforelse
        </div>
    </section>
    @unless($isPiket)
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Sorotan Prestasi</h2><p class="panel-subtitle">Prestasi siswa terbaru.</p></div><a class="btn btn-secondary btn-small" href="{{ route('achievements.index') }}">Lihat Semua</a></div>
        <div class="panel-body">
            @forelse($recentAchievements as $achievement)
                <div class="record-item">
                    <strong>{{ $achievement->competition_name }}</strong>
                    <p>{{ $achievement->award }} · {{ $achievement->level }}</p>
                    <div class="record-meta"><span>{{ $achievement->achievement_date?->format('d M Y') }}</span><span>{{ $achievement->field }}</span></div>
                    <div class="record-meta"><span>{{ $achievement->students->pluck('name')->join(', ') }}</span></div>
                </div>
            @empty
                <div class="empty-state"><strong>Belum ada prestasi</strong>Data prestasi akan tampil di sini setelah dicatat.</div>
            @endforelse
        </div>
    </section>
    @endunless
</div>
@endsection
