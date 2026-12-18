<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SEKOLAH UTSMAN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app-frame">
        @include('partials.sidebar')
        <div class="workspace">
            @include('partials.header')
            <main class="main-content">
                @include('partials.flash')
                @include('partials.page-title')
                @yield('content')
            </main>
            <footer class="footer-note">© {{ date('Y') }} SDIT Utsman Bin Affan Surabaya</footer>
        </div>
    </div>
    <div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleSidebar(false)"></div>
    <script>
        function toggleSidebar(force) {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const open = typeof force === 'boolean' ? force : !sidebar.classList.contains('is-open');
            sidebar.classList.toggle('is-open', open);
            overlay.classList.toggle('is-visible', open);
        }
        document.querySelectorAll('[data-confirm]').forEach(function (el) {
            el.addEventListener('click', function (event) {
                if (!window.confirm(el.getAttribute('data-confirm'))) event.preventDefault();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
