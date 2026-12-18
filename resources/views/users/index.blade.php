@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('page-description', 'Kelola akun IT Admin, Wali Kelas, Guru Piket, dan Kepala Sekolah. Akun Siswa/Orang Tua dibuat otomatis dari NISN siswa.')

@section('content')

<div class="help-note" style="margin-bottom:15px">
    Skema akun Wali Kelas masih menunggu hasil pengujian. Sistem mendukung satu akun Wali Kelas yang ditautkan ke beberapa kelas maupun akun berbeda untuk setiap Wali Kelas melalui penugasan kelas di bawah ini. Belum ada satu skema yang dikunci.
</div>

{{-- Tambah Akun --}}
<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Tambah Akun Pengguna</h2>
            <p class="panel-subtitle">
                Nama Pengguna sekaligus digunakan sebagai Username.
                Guru Piket menggunakan satu akun bersama.
            </p>
        </div>
    </div>

    <div class="panel-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label">Nama Pengguna / Username *</label>
                    <input
                        class="form-control"
                        name="name"
                        value="{{ old('name') }}"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <small style="color:#dc2626">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="form-label">Kata Sandi *</label>
                    <input
                        class="form-control"
                        type="password"
                        name="password"
                        minlength="8"
                        maxlength="100"
                        required
                    >
                    @error('password')
                        <small style="color:#dc2626">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="form-label">Peran *</label>
                    <select class="form-control" name="role" id="new-role" required>
                        <option value="it_admin">IT Admin</option>
                        <option value="wali_kelas">Wali Kelas</option>
                        <option value="guru_piket">Guru Piket</option>
                        <option value="kepala_sekolah">Kepala Sekolah</option>
                    </select>
                    @error('role')
                        <small style="color:#dc2626">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field" id="class-assignment-field">
                    <label class="form-label">
                        Kelas yang Ditugaskan untuk Wali Kelas
                    </label>

                    <select class="form-control" name="class_ids[]" id="new-role" required>
                        @foreach($classes as $class)
                            <option
                                value="{{ $class->id }}"
                                @selected(in_array($class->id, old('class_ids', [])))
                            >
                                {{ $class->name }} — {{ $class->academicYear?->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="form-help">
                        Pilih salah satu kelas.
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

{{-- Import Akun --}}
<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Import Akun Pengguna</h2>
            <p class="panel-subtitle">
                Tambahkan beberapa akun sekaligus melalui file Excel.
            </p>
        </div>
    </div>

    <div class="panel-body">
        <form
            method="POST"
            action="{{ route('users.import') }}"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="form-field">
                <label class="form-label">File Excel *</label>

                <input
                    class="form-control"
                    type="file"
                    name="file"
                    accept=".xlsx,.xls,.csv"
                    required
                >

                <div class="form-help">
                    Format yang didukung: XLSX, XLS, dan CSV. Maksimal 5 MB.
                </div>

                <div class="form-help" style="margin-top:8px">
                    Susunan kolom Excel:
                    <strong>Nama Pengguna, Password, Peran, Kelas</strong>.
                    Kolom Kelas dapat diisi beberapa nama kelas dengan pemisah titik koma (;).
                </div>

                <div class="form-help">
                    Nilai Peran harus menggunakan kode:
                    <strong>it_admin</strong>,
                    <strong>wali_kelas</strong>,
                    <strong>guru_piket</strong>, atau
                    <strong>kepala_sekolah</strong>.
                </div>

                @error('file')
                    <small style="color:#dc2626; display:block; margin-top:8px">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <div class="form-actions">
                <button class="btn btn-primary">Import Akun</button>
            </div>
        </form>
    </div>
</div>

{{-- Daftar Akun --}}
<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Daftar Akun</h2>
            <p class="panel-subtitle">
                {{ $users->total() }} akun terdaftar
            </p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Pengguna/Username</th>
                    <th>Peran</th>
                    <th>Kelas Ditugaskan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <span class="table-primary">
                                {{ $user->name }}
                            </span>

                            @if($user->username !== $user->name)
                                <small style="display:block; opacity:.7; margin-top:3px">
                                    Username: {{ $user->username }}
                                </small>
                            @endif
                        </td>

                        <td>{{ $user->displayRole() }}</td>

                        <td>
                            {{ $user->assignedClasses->pluck('name')->join(', ') ?: '—' }}
                        </td>

                        <td>
                            <div style="display:flex; align-items:center; gap:8px; flex-wrap:nowrap">

                                {{-- Tombol Edit --}}
                                <details>
                                    <summary class="btn btn-secondary btn-small">
                                        Edit
                                    </summary>

                                    <form
                                        method="POST"
                                        action="{{ route('users.update', $user) }}"
                                        class="panel-body"
                                        style="min-width:260px"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <label class="form-label">
                                            Nama Pengguna/Username
                                        </label>

                                        <input
                                            class="form-control"
                                            name="name"
                                            value="{{ $user->name }}"
                                            maxlength="100"
                                            required
                                        >

                                        <label class="form-label" style="margin-top:8px">
                                            Kata Sandi Baru (opsional)
                                        </label>

                                        <input
                                            class="form-control"
                                            type="password"
                                            name="password"
                                            minlength="8"
                                            maxlength="100"
                                        >

                                        @if($user->role === 'wali_kelas')
                                            <label class="form-label" style="margin-top:8px">
                                                Kelas Ditugaskan
                                            </label>

                                            <select
                                                class="form-control"
                                                name="class_ids[]"
                                                multiple
                                                size="4"
                                            >
                                                @foreach($classes as $class)
                                                    <option
                                                        value="{{ $class->id }}"
                                                        @selected($user->assignedClasses->contains('id', $class->id))
                                                    >
                                                        {{ $class->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif

                                        <input
                                            type="hidden"
                                            name="is_active"
                                            value="0"
                                        >

                                        <label class="checkbox-row">
                                            <input
                                                type="checkbox"
                                                name="is_active"
                                                value="1"
                                                @checked($user->is_active)
                                            >
                                            Akun aktif
                                        </label>

                                        <button
                                            class="btn btn-primary btn-small"
                                            style="margin-top:10px"
                                        >
                                            Simpan
                                        </button>
                                    </form>
                                </details>

                                {{-- Tombol Hapus --}}
                                <form
                                    method="POST"
                                    action="{{ route('users.destroy', $user) }}"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus akun ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-secondary btn-small"
                                        style="color:#dc2626; border-color:#fecaca"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <strong>Belum ada akun</strong>
                                Tambahkan akun pengelola sesuai kebutuhan.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <span>{{ $users->total() }} akun</span>
        {{ $users->links() }}
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const role = document.getElementById('new-role');
    const field = document.getElementById('class-assignment-field');

    function sync() {
        field.style.display = role.value === 'wali_kelas' ? 'block' : 'none';
    }

    role.addEventListener('change', sync);
    sync();
});
</script>
@endpush