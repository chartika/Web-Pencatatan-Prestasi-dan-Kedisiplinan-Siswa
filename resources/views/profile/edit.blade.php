@extends('layouts.app')
@section('title', 'Profil & Kata Sandi')
@section('page-title', 'Profil & Kata Sandi')
@section('page-description', 'Informasi akun yang sedang digunakan dan penggantian kata sandi.')
@section('content')
<div class="two-column">
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Informasi Akun</h2></div></div>
        <div class="panel-body">
            <div class="detail-list">
                <div class="detail-item"><small>Nama</small><strong>{{ $user->name }}</strong></div>
                <div class="detail-item"><small>Username</small><strong>{{ $user->username }}</strong></div>
                <div class="detail-item"><small>Peran</small><strong>{{ $user->displayRole() }}</strong></div>
            </div>
        </div>
    </section>
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Ubah Kata Sandi</h2><p class="panel-subtitle">Gunakan kata sandi minimal 8 karakter.</p></div></div>
        <div class="panel-body">
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')
                <label class="form-label">Kata Sandi Saat Ini</label><input class="form-control" type="password" name="current_password" required>
                <label class="form-label" style="margin-top:12px">Kata Sandi Baru</label><input class="form-control" type="password" name="password" minlength="8" required>
                <label class="form-label" style="margin-top:12px">Konfirmasi Kata Sandi Baru</label><input class="form-control" type="password" name="password_confirmation" minlength="8" required>
                <div class="form-actions"><button class="btn btn-primary">Perbarui Kata Sandi</button></div>
            </form>
        </div>
    </section>
</div>
@endsection
