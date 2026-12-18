@extends('layouts.app')
@section('title', 'Perilaku Positif')
@section('page-title', 'Perilaku Positif')
@section('page-description', 'Pencatatan perilaku positif siswa sebagai bagian dari riwayat perkembangan.')
@section('content')
@if($canCreate)
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Tambah Catatan Perilaku Positif</h2><p class="panel-subtitle">Tanggal dan identitas penginput tersimpan bersama catatan.</p></div></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('positive-behaviors.store') }}">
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
                        Pilih satu atau beberapa siswa. Setiap siswa akan mendapatkan
                        catatan perilaku positif tersendiri.
                    </div>

                    @error('student_ids')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-field"><label class="form-label">Kategori</label><select class="form-control" name="category_id"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Tanggal Perilaku *</label><input class="form-control" type="date" name="behavior_date" value="{{ old('behavior_date',date('Y-m-d')) }}" required></div>
                <div class="form-field full"><label class="form-label">Deskripsi *</label><textarea class="form-control" name="description" required>{{ old('description') }}</textarea></div>
            </div>
            <div class="form-actions"><button class="btn btn-primary">Simpan Catatan</button></div>
        </form>
    </div>
</div>
@endif
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Daftar Perilaku Positif</h2><p class="panel-subtitle">{{ $records->total() }} catatan</p></div></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Tanggal</th><th>Siswa</th><th>Kategori</th><th>Deskripsi</th><th>Dicatat Oleh</th></tr></thead><tbody>
    @forelse($records as $record)
        <tr><td>{{ $record->behavior_date?->format('d/m/Y') }}</td><td><span class="table-primary">{{ $record->student?->name }}</span><span class="table-secondary">{{ $record->class_name_snapshot }}</span></td><td>{{ $record->category?->name ?? '—' }}</td><td>{{ $record->description }}</td><td>{{ $record->recorder?->name }}</td></tr>
    @empty <tr><td colspan="5"><div class="empty-state"><strong>Belum ada catatan perilaku positif</strong></div></td></tr> @endforelse
    </tbody></table></div>
    <div class="pagination"><span>{{ $records->total() }} catatan</span>{{ $records->links() }}</div>
</div>
@endsection
