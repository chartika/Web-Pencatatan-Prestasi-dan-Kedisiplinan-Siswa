@extends('layouts.app')
@section('title', $editing ? 'Edit Data Siswa' : 'Tambah Siswa')
@section('page-title', $editing ? 'Edit Data Siswa' : 'Tambah Siswa')
@section('page-description', 'Lengkapi identitas utama siswa sesuai data administrasi sekolah.')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Identitas Siswa</h2><p class="panel-subtitle">Kolom bertanda wajib harus diisi.</p></div><a class="btn btn-secondary btn-small" href="{{ route('students.index') }}">Kembali</a></div>
    <div class="panel-body">
        <form method="POST" action="{{ $editing ? route('students.update', $student) : route('students.store') }}">
            @csrf
            @if($editing) @method('PUT') @endif
            <div class="form-grid">
                <div class="form-field"><label class="form-label">NISN *</label><input class="form-control" name="nisn" value="{{ old('nisn', $student->nisn) }}" required maxlength="20"></div>
                <div class="form-field"><label class="form-label">NIS *</label><input class="form-control" name="nis" value="{{ old('nis', $student->nis) }}" required maxlength="30"></div>
                <div class="form-field"><label class="form-label">Nama Lengkap *</label><input class="form-control" name="name" value="{{ old('name', $student->name) }}" required></div>
                <div class="form-field"><label class="form-label">Jenis Kelamin *</label><select class="form-control" name="gender" required><option value="">Pilih jenis kelamin</option><option value="L" @selected(old('gender',$student->gender)==='L')>Laki-laki</option><option value="P" @selected(old('gender',$student->gender)==='P')>Perempuan</option></select></div>
                <div class="form-field"><label class="form-label">Kelas *</label><select class="form-control" name="class_id" required><option value="">Pilih kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(old('class_id',$student->class_id)==$class->id)>{{ $class->name }} — {{ $class->academicYear?->name }}</option>@endforeach</select></div>
            </div>
            <div class="help-note" style="margin-top:17px">Akun Siswa/Orang Tua dibuat dengan username dan kata sandi awal menggunakan NISN siswa. Satu akun terhubung dengan satu data siswa.</div>
            <div class="form-actions"><a class="btn btn-secondary" href="{{ route('students.index') }}">Batal</a><button class="btn btn-primary" type="submit">{{ $editing ? 'Simpan Perubahan' : 'Simpan Data Siswa' }}</button></div>
        </form>
    </div>
</div>
@endsection
