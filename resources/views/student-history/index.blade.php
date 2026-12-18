@extends('layouts.app')
@section('title', 'Riwayat Perkembangan Siswa')
@section('page-title', 'Riwayat Perkembangan Siswa')
@section('page-description', 'Linimasa catatan siswa lintas tahun ajaran dan semester.')
@section('content')
@forelse($students as $student)
<div class="panel">
    <div class="panel-header">
        <div><h2 class="panel-title">{{ $student->name }}</h2><p class="panel-subtitle">NIS {{ $student->nis }} · Kelas saat ini {{ $student->schoolClass?->name ?? 'Belum ditetapkan' }}</p></div>
        <a class="btn btn-secondary btn-small" href="{{ route('students.show',$student) }}">Buka Profil</a>
    </div>
    <div class="panel-body">
        <div class="record-list">
            @php
                $events = collect();
                foreach($student->disciplineRecords as $r) $events->push(['date'=>$r->incident_date,'title'=>'Kedisiplinan · '.($r->category?->name ?? 'Catatan'),'detail'=>$r->description,'kind'=>'Kedisiplinan']);
                foreach($student->achievements as $r) $events->push(['date'=>$r->achievement_date,'title'=>'Prestasi · '.$r->competition_name,'detail'=>$r->award.' · '.$r->level,'kind'=>'Prestasi']);
                foreach($student->positiveBehaviors as $r) $events->push(['date'=>$r->behavior_date,'title'=>'Perilaku Positif · '.($r->category?->name ?? 'Catatan'),'detail'=>$r->description,'kind'=>'Perilaku Positif']);
                $events = $events->sortByDesc('date')->take(10);
            @endphp
            @forelse($events as $event)
                <div class="record-item"><div class="record-meta"><span>{{ \Illuminate\Support\Carbon::parse($event['date'])->format('d M Y') }}</span><span>{{ $event['kind'] }}</span></div><strong>{{ $event['title'] }}</strong><p>{{ $event['detail'] }}</p></div>
            @empty
                <div class="empty-state">Belum ada riwayat aktivitas untuk siswa ini.</div>
            @endforelse
        </div>
        <div class="panel" style="box-shadow:none;margin:14px 0 0">
            <div class="panel-header"><div><h3 class="panel-title">Riwayat Kelas</h3></div></div>
            <div class="panel-body record-list">
                @forelse($student->enrollments->sortByDesc('start_date') as $enrollment)
                    <div class="record-item"><strong>{{ $enrollment->schoolClass?->name }}</strong><div class="record-meta"><span>T.A. {{ $enrollment->academicYear?->name }}</span><span>{{ $enrollment->start_date?->format('d/m/Y') }}</span><span>{{ $enrollment->end_date?->format('d/m/Y') ?? 'Aktif' }}</span></div></div>
                @empty <div class="empty-state">Riwayat penempatan kelas belum tersedia.</div> @endforelse
            </div>
        </div>
    </div>
</div>
@empty
<div class="panel"><div class="empty-state"><strong>Tidak ada siswa dalam cakupan akun</strong>Riwayat perkembangan belum dapat ditampilkan.</div></div>
@endforelse
<div class="pagination"><span>{{ $students->total() }} siswa</span>{{ $students->links() }}</div>
@endsection
