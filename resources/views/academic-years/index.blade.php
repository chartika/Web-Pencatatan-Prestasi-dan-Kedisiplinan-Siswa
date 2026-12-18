@extends('layouts.app')
@section('title', 'Tahun Ajaran & Semester')
@section('page-title', 'Tahun Ajaran & Semester')
@section('page-description', 'Atur tahun ajaran aktif serta semester Ganjil dan Genap.')
@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Tambah Tahun Ajaran</h2>
        </div>
    </div>

    <div class="panel-body">
        <form method="POST" action="{{ route('academic-years.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label">Nama Tahun Ajaran *</label>
                    <input class="form-control" name="name"
                        value="{{ old('name') }}"
                        placeholder="2026/2027" required>
                </div>

                <div class="form-field">
                    <label class="form-label">Tanggal Mulai</label>
                    <input class="form-control" type="date"
                        name="start_date" value="{{ old('start_date') }}">
                </div>

                <div class="form-field">
                    <label class="form-label">Tanggal Selesai</label>
                    <input class="form-control" type="date"
                        name="end_date" value="{{ old('end_date') }}">
                </div>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary">Tambah Tahun Ajaran</button>
            </div>
        </form>
    </div>
</div>

@foreach($years as $year)
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">
                    Tahun Ajaran {{ $year->name }}

                    @if($year->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @endif
                </h2>

                <p class="panel-subtitle">
                    {{ $year->start_date?->format('d M Y') ?? 'Tanggal belum diatur' }}
                    —
                    {{ $year->end_date?->format('d M Y') ?? 'Tanggal belum diatur' }}
                </p>
            </div>

            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                @if(!$year->is_active)
                    <form method="POST"
                        action="{{ route('academic-years.activate', $year) }}">
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-secondary btn-small">
                            Jadikan Aktif
                        </button>
                    </form>
                @endif

                <a href="{{ route('academic-years.edit', $year) }}"
                    class="btn btn-secondary btn-small">
                    Edit
                </a>

                @if(!$year->is_active)
                    <form method="POST"
                        action="{{ route('academic-years.destroy', $year) }}">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-small"
                            data-confirm="Yakin ingin menghapus tahun ajaran {{ $year->name }} beserta semester di dalamnya?">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="panel-body">
            <div class="quick-links">
                @forelse($year->semesters as $semester)
                    <div class="quick-link">
                        <div style="flex:1">
                            <strong>Semester {{ $semester->name }}</strong>
                            <small>Tahun Ajaran {{ $year->name }}</small>
                        </div>

                        <a href="{{ route('semesters.edit', $semester) }}"
                            class="btn btn-secondary btn-small">
                            Edit
                        </a>

                        <form method="POST"
                            action="{{ route('semesters.destroy', $semester) }}">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-small"
                                data-confirm="Yakin ingin menghapus Semester {{ $semester->name }}?">
                                Hapus
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="empty-state">
                        <strong>Belum ada semester</strong>
                        Semester belum tersedia untuk tahun ajaran ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endforeach

<div class="pagination">
    <span>{{ $years->total() }} tahun ajaran</span>
    {{ $years->links() }}
</div>

@endsection