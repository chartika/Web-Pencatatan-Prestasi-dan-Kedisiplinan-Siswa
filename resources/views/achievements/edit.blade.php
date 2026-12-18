@extends('layouts.app')
@section('title', 'Edit Prestasi')
@section('page-title', 'Edit Data Prestasi')
@section('page-description', 'Perbarui data kompetisi atau daftar anggota tim pada satu catatan prestasi.')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">{{ $achievement->competition_name }}</h2><p class="panel-subtitle">Prestasi individu/kelompok</p></div></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('achievements.update',$achievement) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-field full"><label class="form-label">Siswa / Anggota Tim *</label><select class="form-control" name="student_ids[]" multiple required size="6">@foreach($students as $student)<option value="{{ $student->id }}" @selected($achievement->students->contains('id',$student->id))>{{ $student->name }} — {{ $student->schoolClass?->name }}</option>@endforeach</select><div class="form-help">Satu catatan dapat dihubungkan ke beberapa siswa.</div></div>
                <div class="form-field"><label class="form-label">Bidang Prestasi *</label><select class="form-control" name="field" required>@foreach(['Akademik','Nonakademik'] as $field)<option @selected($achievement->field===$field)>{{ $field }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Kategori</label><select class="form-control" name="category_id"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($achievement->category_id==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Nama Kompetisi *</label><input class="form-control" name="competition_name" value="{{ $achievement->competition_name }}" required></div>
                <div class="form-field"><label class="form-label">Tingkat *</label><select class="form-control" name="level" required>@foreach(['Sekolah','Kabupaten/Kota','Provinsi','Nasional','Internasional'] as $level)<option @selected($achievement->level===$level)>{{ $level }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Peringkat/Gelar *</label><input class="form-control" name="award" value="{{ $achievement->award }}" required></div>
                <div class="form-field"><label class="form-label">Tanggal *</label><input class="form-control" type="date" name="achievement_date" value="{{ $achievement->achievement_date?->format('Y-m-d') }}" required></div>
                <div class="form-field"><label class="form-label">Penyelenggara</label><input class="form-control" name="organizer" value="{{ $achievement->organizer }}" required></div>
                <div class="form-field"><label class="form-label">Ganti Bukti</label><input class="form-control" type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png"></div>
                <div class="form-field full"><label class="form-label">Keterangan</label><textarea class="form-control" name="description">{{ $achievement->description }}</textarea></div>
            </div>
            <div class="form-actions"><a class="btn btn-secondary" href="{{ route('achievements.index') }}">Batal</a><button class="btn btn-primary">Simpan Perubahan</button></div>
        </form>
    </div>
</div>
@endsection
