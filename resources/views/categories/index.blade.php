@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')
@section('page-description', 'Kategori yang dibuat berlaku secara global untuk pengguna yang memiliki hak akses terkait.')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Tambah Kategori</h2><p class="panel-subtitle">Wali kelas dan IT Admin dapat menambahkan kategori baru.</p></div></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field"><label class="form-label">Nama Kategori *</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
                <div class="form-field"><label class="form-label">Jenis Catatan Aktivitas *</label><select class="form-control" name="type" required><option value="">Pilih jenis</option><option value="discipline">Kedisiplinan</option><option value="achievement">Prestasi</option><option value="student_note">Perilaku positif</option></select></div>
                <div class="form-field full"><label class="form-label">Keterangan</label><textarea class="form-control" name="description">{{ old('description') }}</textarea></div>
            </div>
            <div class="form-actions"><button class="btn btn-primary">Tambah Kategori</button></div>
        </form>
    </div>
</div>
<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Daftar Kategori Global</h2>
            <p class="panel-subtitle">
                Kategori dapat digunakan lintas kelas dan lintas pengguna sesuai jenisnya.
            </p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Jenis Catatan Aktivitas</th>
                    <th>Dibuat Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <span class="table-primary">
                                {{ $category->name }}
                            </span>
                            <span class="table-secondary">
                                {{ $category->description }}
                            </span>
                        </td>

                        <td>
                            {{ [
                                'discipline' => 'Kedisiplinan',
                                'achievement' => 'Prestasi',
                                'student_note' => 'Perilaku positif'
                            ][$category->type] ?? $category->type }}
                        </td>

                        <td>
                            {{ $category->creator?->name ?? 'Sistem' }}
                        </td>

                        <td>
                            @if($isAdmin)
                                <form method="POST"
                                    action="{{ route('categories.destroy', $category) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-small"
                                        data-confirm="Apakah kamu yakin ingin menghapus kategori ini secara permanen?">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <strong>Belum ada kategori</strong>
                                Silakan tambahkan kategori yang dibutuhkan.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <span>{{ $categories->total() }} kategori</span>
        {{ $categories->links() }}
    </div>
</div>
@endsection
