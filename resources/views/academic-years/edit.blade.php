@extends('layouts.app')
@section('title', 'Edit Tahun Ajaran')
@section('page-title', 'Edit Tahun Ajaran')
@section('page-description', 'Perbarui informasi tahun ajaran.')
@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Edit Tahun Ajaran {{ $academicYear->name }}</h2>
        </div>
    </div>

    <div class="panel-body">
        <form method="POST"
            action="{{ route('academic-years.update', $academicYear) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label">Nama Tahun Ajaran *</label>
                    <input class="form-control"
                        name="name"
                        value="{{ old('name', $academicYear->name) }}"
                        placeholder="2026/2027"
                        required>
                </div>

                <div class="form-field">
                    <label class="form-label">Tanggal Mulai</label>
                    <input class="form-control"
                        type="date"
                        name="start_date"
                        value="{{ old('start_date', $academicYear->start_date?->format('Y-m-d')) }}">
                </div>

                <div class="form-field">
                    <label class="form-label">Tanggal Selesai</label>
                    <input class="form-control"
                        type="date"
                        name="end_date"
                        value="{{ old('end_date', $academicYear->end_date?->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('academic-years.index') }}"
                    class="btn btn-secondary">
                    Batal
                </a>

                <button class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection