@extends('layouts.app')
@section('title', 'Edit Semester')
@section('page-title', 'Edit Semester')
@section('page-description', 'Perbarui nama semester pada tahun ajaran.')
@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Edit Semester</h2>
            <p class="panel-subtitle">
                Tahun Ajaran {{ $semester->academicYear->name }}
            </p>
        </div>
    </div>

    <div class="panel-body">
        <form method="POST"
            action="{{ route('semesters.update', $semester) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label">Nama Semester *</label>

                    <select class="form-control" name="name" required>
                        <option value="Ganjil"
                            {{ old('name', $semester->name) === 'Ganjil' ? 'selected' : '' }}>
                            Ganjil
                        </option>

                        <option value="Genap"
                            {{ old('name', $semester->name) === 'Genap' ? 'selected' : '' }}>
                            Genap
                        </option>
                    </select>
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