@php
    $user = auth()->user();
    $role = $user?->role;
    $isAdmin = $role === 'it_admin';
    $isWali = $role === 'wali_kelas';
    $isPiket = $role === 'guru_piket';
    $isParent = $role === 'siswa_orang_tua';
    $isPrincipal = $role === 'kepala_sekolah';
    $activitiesOpen = request()->is('discipline*') || request()->is('achievements*') || request()->is('positive-behaviors*');
@endphp
<aside class="sidebar no-print">
    <div class="sidebar-mobile-head">
        <strong>Menu Navigasi</strong>
        <button class="icon-button" type="button" onclick="toggleSidebar(false)" aria-label="Tutup menu">×</button>
    </div>
    <div class="sidebar-user-card">
        <!--<div class="avatar">{{ strtoupper(mb_substr($user?->name ?? 'U', 0, 1)) }}</div>
        <div class="sidebar-user-meta">
            <div class="sidebar-user-name">{{ $user?->name }}</div>
            <div class="sidebar-user-role">{{ $user?->displayRole() }}</div>
        </div>
        <span class="status-dot" title="Akun aktif"></span> -->
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('image/logo.jpeg') }}" style="width: 200px; height: 60px; display: block; margin: 0 auto;" alt="Logo">
        </a>
    </div>

    <nav class="sidebar-nav" aria-label="Menu utama">
        <div class="nav-section-label">Menu Utama</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <span class="nav-icon"></span><span>Dashboard</span>
        </a>
        @unless($isPiket)
            <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                <span class="nav-icon"></span><span>Data Siswa</span>
            </a>
        @endunless

        <details class="nav-group" {{ $activitiesOpen ? 'open' : '' }}>
            <summary class="nav-link">
                <span class="nav-icon"></span><span>Catatan Aktivitas</span><span class="nav-chevron">+</span>
            </summary>
            <div class="nav-submenu">
                <a class="nav-sub-link {{ request()->routeIs('discipline.*') ? 'active' : '' }}" href="{{ route('discipline.index') }}">Kedisiplinan</a>
                @unless($isPiket)
                    <a class="nav-sub-link {{ request()->routeIs('achievements.*') ? 'active' : '' }}" href="{{ route('achievements.index') }}">Prestasi</a>
                    <a class="nav-sub-link {{ request()->routeIs('positive-behaviors.*') ? 'active' : '' }}" href="{{ route('positive-behaviors.index') }}">Perilaku Positif</a>
                @endunless
            </div>
        </details>

        @unless($isPiket)
            <a class="nav-link {{ request()->routeIs('student-history.*') ? 'active' : '' }}" href="{{ route('student-history.index') }}">
                <span class="nav-icon"></span><span>Riwayat Perkembangan</span>
            </a>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <span class="nav-icon"></span><span>Laporan Perkembangan</span>
            </a>
        @endunless

        @if($isAdmin || $isWali)
            <div class="nav-section-label nav-section-spaced">Pengelolaan</div>
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                <span class="nav-icon"></span><span>Kelola Kategori</span>
            </a>
        @endif

        @if($isAdmin)
            <div class="nav-section-label nav-section-spaced">Administrasi IT</div>
            <a class="nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}" href="{{ route('classes.index') }}">
                <span class="nav-icon"></span><span>Manajemen Kelas</span>
            </a>
            <a class="nav-link {{ request()->routeIs('academic-years.*') ? 'active' : '' }}" href="{{ route('academic-years.index') }}">
                <span class="nav-icon"></span><span>Tahun Ajaran</span>
            </a>
            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <span class="nav-icon"></span><span>Manajemen Pengguna</span>
            </a>
            <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                <span class="nav-icon"></span><span>Pengaturan Sistem</span>
            </a>
            <a class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}" href="{{ route('audit-logs.index') }}">
                <span class="nav-icon"></span><span>Audit Log</span>
            </a>
        @endif
    </nav>
    <div class="sidebar-bottom">
        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
            <span class="nav-icon"></span><span>Profil & Kata Sandi</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-link nav-logout" type="submit"><span class="nav-icon">⇥</span><span>Keluar</span></button>
        </form>
    </div>
</aside>
