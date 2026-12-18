@extends('layouts.app')
@section('title', 'Audit Log')
@section('page-title', 'Audit Log')
@section('page-description', 'Riwayat tindakan pengguna di dalam aplikasi.')
@section('content')
<div class="panel">
    <form class="filter-bar" method="GET" action="{{ route('audit-logs.index') }}">
        <div class="filter-field search"><label class="form-label">Cari aktivitas</label><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Deskripsi atau modul"></div>
        <div class="filter-field"><label class="form-label">Modul</label><select class="form-control" name="module"><option value="">Semua modul</option>@foreach(['students','discipline','achievements','categories','positive_behaviors','users','classes','academic_years'] as $module)<option value="{{ $module }}" @selected(request('module')===$module)>{{ $module }}</option>@endforeach</select></div>
        <button class="btn btn-secondary">Terapkan</button>
        <a class="btn btn-secondary" href="{{ route('audit-logs.index') }}">Reset</a>
    </form>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Modul</th><th>Deskripsi</th><th>IP</th></tr></thead><tbody>
    @forelse($logs as $log)
        <tr><td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td><td>{{ $log->user?->name ?? 'Pengguna tidak tersedia' }}</td><td>{{ $log->action }}</td><td><span class="badge">{{ $log->module }}</span></td><td>{{ $log->description }}</td><td>{{ $log->ip_address ?? '—' }}</td></tr>
    @empty <tr><td colspan="6"><div class="empty-state"><strong>Belum ada aktivitas</strong>Aktivitas yang dicatat sistem akan tampil di sini.</div></td></tr> @endforelse
    </tbody></table></div>
    <div class="pagination"><span>{{ $logs->total() }} aktivitas</span>{{ $logs->links() }}</div>
</div>
@endsection
