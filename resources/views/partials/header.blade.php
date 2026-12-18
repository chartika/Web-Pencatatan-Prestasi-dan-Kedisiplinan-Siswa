<link
    href="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/css/tom-select.css"
    rel="stylesheet"
>

<header class="top-header no-print">
    <div class="header-left">
        <button class="mobile-menu-button" type="button" onclick="toggleSidebar(true)" aria-label="Buka navigasi">☰</button>
        <!-- <a class="school-brand" href="{{ route('dashboard') }}">
            <span class="school-brand-mark">U</span>
            <span class="school-brand-text"><strong>SEKOLAH UTSMAN</strong><small>SDIT Utsman Bin Affan Surabaya</small></span>
        </a> -->
    </div>
    <div class="header-right">
        @if($activeAcademicYear)
            <div class="academic-pill">
                <span>T.A. {{ $activeAcademicYear->name }}</span>
            </div>
        @endif
        <div class="header-account">
            <span class="header-account-name">{{ auth()->user()->name }}</span>
            <span class="header-account-role">{{ auth()->user()->displayRole() }}</span>
        </div>
    </div>
</header>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/js/tom-select.complete.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-student-select').forEach(function (element) {

            // Mencegah inisialisasi berulang
            if (element.tomselect) {
                return;
            }

            new TomSelect(element, {
                plugins: ['remove_button'],

                // Hanya boleh memilih data yang sudah tersedia
                create: false,

                // Kolom pencarian berdasarkan teks nama dan kelas
                searchField: ['text'],

                // Tampilkan hasil yang sesuai dengan pencarian
                highlight: true,

                // Dropdown tetap terbuka setelah memilih siswa
                closeAfterSelect: false,

                // Sembunyikan data yang sudah dipilih dari dropdown
                hideSelected: true,

                // Petunjuk pada kolom pencarian
                placeholder: 'Cari nama siswa atau kelas...'
            });
        });
    });
</script>
