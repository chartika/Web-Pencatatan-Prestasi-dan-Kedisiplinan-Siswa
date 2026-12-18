@extends('layouts.app')
@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')
@section('page-description', 'Identitas sekolah, kategori aktivitas, dan pengaturan operasional aplikasi.')
@section('content')
<div class="two-column">
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Identitas Sekolah</h2><p class="panel-subtitle">Identitas yang digunakan pada aplikasi dan laporan.</p></div></div>
        <div class="panel-body">
            <div class="detail-list">
                <div class="detail-item"><small>Nama Sekolah</small><strong>SDIT Utsman Bin Affan Surabaya</strong></div>
                <div class="detail-item"><small>Nama Identitas Aplikasi</small><strong>SEKOLAH UTSMAN</strong></div>
                <div class="detail-item"><small>Platform</small><strong>Mobile Web</strong></div>
                <div class="detail-item"><small>Database</small><strong>PostgreSQL Lokal</strong></div>
            </div>
            <p class="form-help" style="margin-top:14px">Identitas sekolah dipertahankan sesuai aplikasi sumber. Form pengaturan identitas visual/logo perlu disesuaikan setelah berkas logo asli dari ZIP tersedia secara utuh.</p>
        </div>
    </section>
    <section class="panel">
        <div class="panel-header"><div><h2 class="panel-title">Konfigurasi Aplikasi</h2><p class="panel-subtitle">Konfigurasi teknis lingkungan lokal.</p></div></div>
        <div class="panel-body">
            <div class="record-list">
                <div class="record-item"><strong>Backend</strong><p>Laravel + PHP</p></div>
                <div class="record-item"><strong>Frontend</strong><p>HTML, CSS, Blade, dan Vanilla JavaScript</p></div>
                <div class="record-item"><strong>Database</strong><p>PostgreSQL lokal melalui Laragon</p></div>
                <div class="record-item"><strong>Pengelolaan Database</strong><p>pgAdmin atau DBeaver; tidak menggunakan phpMyAdmin.</p></div>
            </div>
        </div>
    </section>
</div>
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Pengelolaan Kategori</h2><p class="panel-subtitle">Kategori dikelola pada menu khusus dan disimpan secara global.</p></div><a class="btn btn-primary" href="{{ route('categories.index') }}">Buka Kelola Kategori</a></div>
    <div class="panel-body"><p class="muted">IT Admin dan Wali Kelas dapat menambahkan kategori perilaku/pelanggaran, prestasi, serta catatan/penilaian siswa.</p></div>
</div>
<div class="help-note">Mekanisme target prestasi dan detail kebijakan penggantian kata sandi awal belum ditetapkan sekolah. Bagian tersebut tidak diberi alur baru pada tahap ini.</div>
@endsection
