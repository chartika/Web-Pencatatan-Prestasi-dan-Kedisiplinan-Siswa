@extends('layouts.app')
@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')
@section('page-description', 'Kelola dan telusuri data siswa sesuai kelas yang menjadi cakupan akun Anda.')
@section('page-actions')
    <a class="btn btn-secondary" href="{{ route('students.export') }}">Ekspor Excel</a>
    @if($isAdmin)
        <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data" class="inline-import-form">
            @csrf
            <label class="btn btn-secondary">Impor Excel <input type="file" name="file" accept=".xlsx,.xls,.csv" required hidden onchange="this.form.submit()"></label>
        </form>
    @endif
    @if($canManage)
        <a class="btn btn-primary" href="{{ route('students.create') }}">＋ Tambah Siswa</a>
    @endif
@endsection
@section('content')
<div class="panel">
    <form class="filter-bar" method="GET" action="{{ route('students.index') }}">
        <div class="filter-field search"><label class="form-label">Cari siswa</label><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Nama, NIS, atau NISN"></div>
        <div class="filter-field"><label class="form-label">Kelas</label><select class="form-control" name="class_id"><option value="">Semua kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(request('class_id')==$class->id)>{{ $class->name }}</option>@endforeach</select></div>
        <div class="filter-field"><label class="form-label">Status</label><select class="form-control" name="status"><option value="">Semua status</option><option value="aktif" @selected(request('status')==='aktif')>Aktif</option><option value="arsip" @selected(request('status')==='arsip')>Arsip</option></select></div>
        <button class="btn btn-secondary" type="submit">Terapkan</button>
        <a class="btn btn-secondary" href="{{ route('students.index') }}">Reset</a>
    </form>
    <div class="panel-header"><div><h2 class="panel-title">Daftar Siswa</h2><p class="panel-subtitle">{{ $students->total() }} data ditemukan</p></div></div>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>NISN / NIS</th><th>Nama Lengkap</th><th>Jenis Kelamin</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td><span class="table-primary">{{ $student->nis }}</span><span class="table-secondary">NISN: {{ $student->nisn }}</span></td>
                    <td><a class="table-primary" href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                    <td>{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $student->schoolClass?->name ?? 'Belum ada kelas' }}</td>
                    <td><span class="badge {{ $student->is_active ? 'badge-success' : 'badge-warning' }}">{{ $student->is_active ? 'Aktif' : 'Arsip' }}</span></td>
                    <td><div class="table-actions"><a class="btn btn-secondary btn-small" href="{{ route('students.show', $student) }}">Buka Profil</a>
                        @if($canManage && (auth()->user()->isAdmin() || auth()->user()->canAccessClass((int)$student->class_id)))
                            <a class="btn btn-secondary btn-small" href="{{ route('students.edit', $student) }}">Edit</a>
                        @endif
                        @if($isAdmin && $student->is_active)
                            <form method="POST" action="{{ route('students.archive', $student) }}">@csrf @method('PATCH')<button class="btn btn-danger btn-small" type="submit" data-confirm="Arsipkan data siswa ini?">Arsipkan</button></form>
                        @endif
                        @if($isAdmin)
                            <form method="POST" action="{{ route('students.destroy', $student) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-small" type="submit" data-confirm="Hapus permanen data siswa ini? Catatan kedisiplinan dan perilaku siswa akan ikut terhapus. Prestasi kelompok tetap tersimpan untuk anggota lainnya.">Hapus</button></form>
                        @endif
                    </div></td>
                </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state"><strong>Data siswa belum tersedia</strong>Belum ada siswa yang sesuai dengan filter atau cakupan akun ini.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination"><span>Menampilkan {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} dari {{ $students->total() }} data</span>{{ $students->links() }}</div>
</div>
@endsection
