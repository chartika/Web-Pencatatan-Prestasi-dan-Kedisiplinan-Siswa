@extends('layouts.app')
@section('title', 'Pratinjau Kenaikan Kelas')
@section('page-title', 'Pratinjau Kenaikan Kelas')
@section('page-description', 'Tinjau daftar siswa yang akan dipindahkan sebelum menyimpan perubahan.')
@section('content')
<div class="help-note" style="margin-bottom:15px">Periksa kelas asal, kelas tujuan, dan daftar siswa. Proses ini hanya memindahkan siswa aktif dan membuat riwayat penempatan kelas pada tahun ajaran tujuan.</div>
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">{{ $source->name }} → {{ $target->name }}</h2><p class="panel-subtitle">T.A. {{ $source->academicYear?->name }} → T.A. {{ $target->academicYear?->name }}</p></div><span class="badge badge-info">{{ $students->count() }} siswa</span></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>No.</th><th>NIS</th><th>NISN</th><th>Nama Siswa</th><th>JK</th></tr></thead><tbody>
        @forelse($students as $i=>$student)<tr><td>{{ $i+1 }}</td><td>{{ $student->nis }}</td><td>{{ $student->nisn }}</td><td>{{ $student->name }}</td><td>{{ $student->gender }}</td></tr>@empty<tr><td colspan="5">Tidak ada siswa aktif pada kelas asal.</td></tr>@endforelse
    </tbody></table></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('classes.promote') }}">
            @csrf
            <input type="hidden" name="from_class_id" value="{{ $source->id }}">
            <input type="hidden" name="to_class_id" value="{{ $target->id }}">
            <div class="form-actions"><a class="btn btn-secondary" href="{{ route('classes.index') }}">Batal</a><button class="btn btn-primary" type="submit" data-confirm="Konfirmasi pemindahan {{ $students->count() }} siswa ke kelas {{ $target->name }}?">Konfirmasi Kenaikan Kelas</button></div>
        </form>
    </div>
</div>
@endsection
