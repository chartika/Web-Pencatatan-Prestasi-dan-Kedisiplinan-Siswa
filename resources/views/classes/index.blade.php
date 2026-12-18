@extends('layouts.app')
@section('title', 'Manajemen Kelas')
@section('page-title', 'Manajemen Kelas')
@section('page-description', 'Kelola daftar kelas dan tahun ajaran yang berlaku.')
@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Tambah Kelas</h2>
        </div>
    </div>

    <div class="panel-body">
        <form method="POST" action="{{ route('classes.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label">Tingkat *</label>
                    <select class="form-control" name="grade_level" required>
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}">Kelas {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div class="form-field">
                    <label class="form-label">Nama Kelas *</label>
                    <input class="form-control"
                        name="name"
                        placeholder="Contoh: 4A"
                        required>
                </div>

                <div class="form-field">
                    <label class="form-label">Nama Alias</label>
                    <input class="form-control" name="alias">
                </div>

                <div class="form-field">
                    <label class="form-label">Tahun Ajaran *</label>
                    <select class="form-control" name="academic_year_id" required>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}">
                                {{ $year->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary">Tambah Kelas</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Kenaikan Kelas Massal</h2>
            <p class="panel-subtitle">
                Pindahkan siswa aktif dari kelas tahun ajaran sebelumnya ke kelas pada tahun ajaran berikutnya.
            </p>
        </div>
    </div>

    <div class="panel-body">
        <form method="GET" action="{{ route('classes.promote.preview') }}">
            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label">Kelas Asal *</label>
                    <select class="form-control" name="from_class_id" required>
                        <option value="">Pilih kelas asal</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">
                                {{ $class->name }} — {{ $class->academicYear?->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label class="form-label">Kelas Tujuan *</label>
                    <select class="form-control" name="to_class_id" required>
                        <option value="">Pilih kelas tujuan</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">
                                {{ $class->name }} — {{ $class->academicYear?->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">
                    Pratinjau Kenaikan Kelas
                </button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Daftar Kelas</h2>
            <p class="panel-subtitle">
                Penugasan wali kelas dikelola melalui menu Manajemen Pengguna.
            </p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Tingkat</th>
                    <th>Tahun Ajaran</th>
                    <th>Jumlah Siswa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($classes as $class)
                    <tr>
                        <td>
                            <span class="table-primary">
                                {{ $class->name }}
                            </span>
                        </td>

                        <td>{{ $class->grade_level }}</td>

                        <td>{{ $class->academicYear?->name }}</td>

                        <td>{{ $class->students_count }}</td>

                        <td>
                            <span class="badge {{ $class->is_active ? 'badge-success' : 'badge-warning' }}">
                                {{ $class->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>

                        <td>
                            <div style="display:flex; flex-direction:row; align-items:flex-start; gap:8px; flex-wrap:nowrap;">

                                {{-- Tombol Edit --}}
                                <details style="display:inline-block; flex:0 0 auto;">
                                    <summary class="btn btn-secondary btn-small">
                                        Edit
                                    </summary>

                                    <form method="POST"
                                        action="{{ route('classes.update', $class) }}"
                                        class="panel-body">

                                        @csrf
                                        @method('PUT')

                                        <label class="form-label">Tingkat</label>
                                        <select class="form-control" name="grade_level" required>
                                            @for($i = 1; $i <= 6; $i++)
                                                <option value="{{ $i }}"
                                                    @selected($class->grade_level == $i)>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>

                                        <label class="form-label" style="margin-top:7px">
                                            Nama Kelas
                                        </label>
                                        <input class="form-control"
                                            name="name"
                                            value="{{ $class->name }}"
                                            required>

                                        <label class="form-label" style="margin-top:7px">
                                            Nama Alias
                                        </label>
                                        <input class="form-control"
                                            name="alias"
                                            value="{{ $class->alias }}">

                                        <label class="form-label" style="margin-top:7px">
                                            Tahun Ajaran
                                        </label>
                                        <select class="form-control"
                                            name="academic_year_id"
                                            required>

                                            @foreach($academicYears as $year)
                                                <option value="{{ $year->id }}"
                                                    @selected($class->academic_year_id == $year->id)>
                                                    {{ $year->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <input type="hidden" name="is_active" value="0">

                                        <label class="checkbox-row" style="margin-top:9px">
                                            <input type="checkbox"
                                                name="is_active"
                                                value="1"
                                                @checked($class->is_active)>
                                            Aktif
                                        </label>

                                        <button class="btn btn-primary btn-small"
                                            style="margin-top:9px">
                                            Simpan
                                        </button>
                                    </form>
                                </details>

                                {{-- Tombol Hapus --}}
                                <form method="POST"
                                    action="{{ route('classes.destroy', $class) }}"
                                    style="display:inline-flex; flex:0 0 auto; margin:0;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger btn-small"
                                        data-confirm="Yakin ingin menghapus kelas {{ $class->name }}?">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <strong>Belum ada kelas</strong>
                                Tambahkan kelas terlebih dahulu.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <span>{{ $classes->total() }} kelas</span>
        {{ $classes->links() }}
    </div>
</div>

@endsection