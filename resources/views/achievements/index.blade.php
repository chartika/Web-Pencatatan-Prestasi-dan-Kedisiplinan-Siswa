@extends('layouts.app')
@section('title', 'Prestasi Siswa')
@section('page-title', 'Prestasi Siswa')
@section('page-description', 'Catatan prestasi akademik dan nonakademik, baik individu maupun kelompok/tim.')
@section('content')
<div class="help-note" style="margin-bottom:15px">Fitur target prestasi belum memiliki mekanisme yang disepakati. Bagian ini tidak diberi alur baru sampai ada keputusan lanjutan dari pihak sekolah.</div>
@if($canManage)
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Tambah Prestasi</h2><p class="panel-subtitle">Pilih beberapa siswa untuk mencatat prestasi kelompok dalam satu rekaman.</p></div></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('achievements.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <!-- input data siswa -->
                <div class="form-field full">
                    <label for="student_ids" class="form-label">
                        Siswa / Anggota Tim *
                    </label>
                    <select
                        id="student_ids"
                        name="student_ids[]"
                        class="form-control js-student-select"
                        multiple
                        required>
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
                        Pilih satu atau beberapa siswa dari daftar yang tersedia.
                    </div>

                    @error('student_ids')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- <div class="form-field full"><label class="form-label">Siswa / Anggota Tim *</label><input class="form-control" name="student_ids[]" multiple required size="5">@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->name }} — {{ $student->schoolClass?->name }}</option>@endforeach</input><div class="form-help">Gunakan Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu siswa.</div></div> -->
                <div class="form-field"><label class="form-label">Bidang Prestasi *</label><select class="form-control" name="field" required><option value="Akademik">Akademik</option><option value="Nonakademik">Nonakademik</option></select></div>
                <div class="form-field"><label class="form-label">Kategori Prestasi</label><select class="form-control" name="category_id"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Nama Lomba/Kompetisi *</label><input class="form-control" name="competition_name" required></div>
                <div class="form-field"><label class="form-label">Tingkat Kompetisi *</label><select class="form-control" name="level" required>@foreach(['Sekolah','Kabupaten/Kota','Provinsi','Nasional','Internasional'] as $level)<option>{{ $level }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Peringkat/Gelar Juara *</label><input class="form-control" name="award" required></div>
                <div class="form-field"><label class="form-label">Tanggal Pelaksanaan *</label><input class="form-control" name="achievement_date" type="date" required></div>
                <div class="form-field"><label class="form-label">Penyelenggara</label><input class="form-control" name="organizer" required></div>
                <div class="form-field"><label class="form-label">Bukti Sertifikat/Dokumentasi</label><input class="form-control" name="proof" type="file" accept=".pdf,.jpg,.jpeg,.png"><div class="form-help">Format PDF/JPG/PNG, maksimal 10 MB. Disimpan pada storage lokal.</div></div>
                <div class="form-field full"><label class="form-label">Keterangan</label><textarea class="form-control" name="description"></textarea></div>
            </div>
            <div class="form-actions"><button class="btn btn-primary">Simpan Prestasi</button></div>
        </form>
    </div>
</div>
@else
<div class="help-note" style="margin-bottom:15px">Akun Anda memiliki akses baca untuk data prestasi yang termasuk cakupannya. Pengelolaan data prestasi saat ini dibatasi pada IT Admin sambil menunggu penetapan kewenangan input dari sekolah.</div>
@endif
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Daftar Prestasi</h2><p class="panel-subtitle">{{ $achievements->total() }} catatan prestasi</p></div></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Siswa/Tim</th><th>Prestasi</th><th>Bidang</th><th>Tingkat</th><th>Tanggal</th><th>Bukti</th><th>Aksi</th></tr></thead><tbody>
        @forelse($achievements as $achievement)
        <tr><td>{{ $achievement->students->pluck('name')->join(', ') }}</td><td><span class="table-primary">{{ $achievement->competition_name }}</span><span class="table-secondary">{{ $achievement->category?->name }} · {{ $achievement->award }}</span></td><td>{{ $achievement->field }}</td><td>{{ $achievement->level }}</td><td>{{ $achievement->achievement_date?->format('d/m/Y') }}</td><td>@if($achievement->proof_path)<a class="btn btn-secondary btn-small" target="_blank" href="{{ asset('storage/'.$achievement->proof_path) }}">Lihat Bukti</a>@else — @endif</td><td>@if($canManage)<a class="btn btn-secondary btn-small" href="{{ route('achievements.edit',$achievement) }}">Edit</a><form method="POST" action="{{ route('achievements.destroy',$achievement) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-small" data-confirm="Hapus catatan prestasi ini?">Hapus</button></form>@else — @endif</td></tr>
        @empty <tr><td colspan="7"><div class="empty-state"><strong>Belum ada prestasi</strong>Data prestasi akan muncul setelah dicatat oleh IT Admin.</div></td></tr> @endforelse
    </tbody></table></div>
    <div class="pagination"><span>{{ $achievements->total() }} prestasi</span>{{ $achievements->links() }}</div>
</div>
@endsection
