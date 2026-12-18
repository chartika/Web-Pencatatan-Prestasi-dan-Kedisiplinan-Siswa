@extends('layouts.app')
@section('title', 'Laporan Perkembangan')
@section('page-title', 'Laporan Perkembangan Siswa')
@section('page-description', 'Pratinjau dan unduh laporan individu maupun rekap kelas dalam format PDF.')
@section('content')
@if($classes->isNotEmpty())
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Rekap Kelas</h2><p class="panel-subtitle">Unduh laporan rekap seluruh siswa pada kelas yang menjadi cakupan akun.</p></div></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Kelas</th><th>Tahun Ajaran</th><th>Jumlah Siswa</th><th>Aksi</th></tr></thead><tbody>
    @foreach($classes as $class)
        <tr><td><span class="table-primary">{{ $class->name }}</span></td><td>{{ $class->academicYear?->name ?? '—' }}</td><td>{{ $class->students_count }}</td><td><a class="btn btn-secondary btn-small" href="{{ route('reports.class.pdf',$class) }}">Unduh Rekap PDF</a></td></tr>
    @endforeach
    </tbody></table></div>
</div>
@endif
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Laporan Individu</h2><p class="panel-subtitle">Laporan dibatasi sesuai cakupan hak akses akun.</p></div></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Aksi</th></tr></thead><tbody>
        @forelse($students as $student)
        <tr><td>{{ $student->nis }}</td><td><span class="table-primary">{{ $student->name }}</span><span class="table-secondary">NISN: {{ $student->nisn }}</span></td><td>{{ $student->schoolClass?->name }}</td><td><a class="btn btn-primary btn-small" href="{{ route('reports.student.pdf',$student) }}">Unduh PDF</a></td></tr>
        @empty <tr><td colspan="4"><div class="empty-state"><strong>Belum ada data siswa</strong></div></td></tr> @endforelse
    </tbody></table></div>
    <div class="pagination"><span>{{ $students->total() }} siswa</span>{{ $students->links() }}</div>
</div>
@endsection
