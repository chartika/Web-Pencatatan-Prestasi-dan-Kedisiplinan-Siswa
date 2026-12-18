@extends('layouts.app')
@section('title', 'Edit Catatan Kedisiplinan')
@section('page-title', 'Edit Catatan Kedisiplinan')
@section('page-description', 'Wali kelas dan guru piket hanya dapat mengedit catatan yang dibuat sendiri.')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Catatan #{{ $record->id }}</h2><p class="panel-subtitle">{{ $record->student?->name }} · dibuat oleh {{ $record->recorder?->name }}</p></div></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('discipline.update', $record) }}">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-field"><label class="form-label">Kategori</label><select class="form-control" name="category_id"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$record->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
                <div class="form-field"><label class="form-label">Tingkat</label><select class="form-control" name="severity">@foreach(['Ringan','Sedang','Berat'] as $severity)<option @selected(old('severity',$record->severity)===$severity)>{{ $severity }}</option>@endforeach</select></div>
                <div class="form-field full"><label class="form-label">Deskripsi *</label><textarea class="form-control" name="description" required>{{ old('description',$record->description) }}</textarea></div>
                <div class="form-field"><label class="form-label">Catatan Pembinaan</label><textarea class="form-control" name="counseling_notes">{{ old('counseling_notes',$record->counseling_notes) }}</textarea></div>
                <div class="form-field"><label class="form-label">Tindak Lanjut</label><textarea class="form-control" name="follow_up_action">{{ old('follow_up_action',$record->follow_up_action) }}</textarea></div>
                <div class="form-field"><label class="form-label">Status</label><select class="form-control" name="status">@foreach(['Belum Ditindaklanjuti','Dalam Proses','Selesai'] as $status)<option @selected(old('status',$record->status)===$status)>{{ $status }}</option>@endforeach</select></div>
            </div>
            <div class="form-actions"><a class="btn btn-secondary" href="{{ route('discipline.index') }}">Batal</a><button class="btn btn-primary">Simpan Perubahan</button></div>
        </form>
    </div>
</div>
@endsection
