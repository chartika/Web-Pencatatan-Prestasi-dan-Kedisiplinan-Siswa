@extends('layouts.app')
@section('title', 'Kedisiplinan')
@section('page-title', 'Kedisiplinan')
@section('page-description', 'Pencatatan perilaku negatif siswa dan tindak lanjut pembinaan. Statistik dan grafik kedisiplinan tidak ditampilkan.')
@section('content')
@if($canCreate)
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Tambah Catatan Kedisiplinan</h2><p class="panel-subtitle">Identitas penginput dan tanggal pencatatan tersimpan otomatis.</p></div></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('discipline.store') }}">
            @csrf
            <div class="form-grid">
                <!-- input data siswa -->
                <div class="form-field full">
                    <label for="student_ids" class="form-label">
                        Siswa *
                    </label>
                    <select
                        id="student_ids"
                        name="student_ids[]"
                        class="form-control js-student-select"
                        multiple
                        required
                    >
                        @foreach($students as $student)
                            <option
                                value="{{ $student->id }}"
                                @selected(in_array($student->id, old('student_ids', [])))
                            >
                                {{ $student->name }}
                                — {{ $student->schoolClass?->name ?? 'Belum ada kelas' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-help">
                        Ketik nama siswa atau kelas untuk mencari data.
                        Pilih satu atau beberapa siswa. Sistem akan membuat satu catatan
                        terpisah untuk setiap siswa yang dipilih.
                    </div>
                    @error('student_ids')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field"><label class="form-label">Kategori Perilaku/Pelanggaran</label><select class="form-control" name="category_id"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Tingkat Pelanggaran *</label><select class="form-control" name="severity" required><option value="Ringan">Ringan</option><option value="Sedang">Sedang</option><option value="Berat">Berat</option></select></div>
                <div class="form-field full"><label class="form-label">Deskripsi Kejadian *</label><textarea class="form-control" name="description" required>{{ old('description') }}</textarea></div>
                <div class="form-field"><label class="form-label">Catatan Pembinaan</label><textarea class="form-control" name="counseling_notes">{{ old('counseling_notes') }}</textarea></div>
                <div class="form-field"><label class="form-label">Tindak Lanjut</label><textarea class="form-control" name="follow_up_action">{{ old('follow_up_action') }}</textarea></div>
            </div>
            <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Catatan</button></div>
        </form>
    </div>
</div>
@endif

<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Daftar Catatan Kedisiplinan</h2><p class="panel-subtitle">{{ $records->total() }} catatan tercatat</p></div><a class="btn btn-secondary btn-small" href="{{ route('discipline.export') }}">Ekspor Excel</a></div>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Tanggal</th><th>Siswa</th><th>Kategori</th><th>Deskripsi</th><th>Penginput</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($records as $record)
                <tr>
                    <td>{{ $record->incident_date?->format('d/m/Y H:i') }}</td>
                    <td><span class="table-primary">{{ $record->student?->name }}</span><span class="table-secondary">Kelas {{ $record->class_name_snapshot }}</span></td>
                    <td>{{ $record->category?->name ?? '—' }}<span class="table-secondary">{{ $record->severity }}</span></td>
                    <td>{{ \Illuminate\Support\Str::limit($record->description, 100) }}</td>
                    <td>{{ $record->recorder?->name }}</td>
                    <td><span class="badge {{ $record->status === 'Selesai' ? 'badge-success' : ($record->status === 'Dalam Proses' ? 'badge-info' : 'badge-warning') }}">{{ $record->status }}</span></td>
                    <td><div class="table-actions">
                        @if(auth()->user()->isAdmin() || (in_array(auth()->user()->role,['wali_kelas','guru_piket'],true) && auth()->id()===$record->recorded_by))
                            <a class="btn btn-secondary btn-small" href="{{ route('discipline.edit', $record) }}">Edit</a>
                        @endif
                        @if($isAdmin)
                            <form method="POST" action="{{ route('discipline.destroy', $record) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-small" type="submit" data-confirm="Hapus catatan ini? Tindakan tidak dapat dibatalkan.">Hapus</button></form>
                        @endif
                    </div></td>
                </tr>
                @empty <tr><td colspan="7"><div class="empty-state"><strong>Belum ada catatan kedisiplinan</strong>Catatan yang tersimpan akan tampil di sini.</div></td></tr> @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination"><span>{{ $records->total() }} catatan</span>{{ $records->links() }}</div>
</div>
@endsection
