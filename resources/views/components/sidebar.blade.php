<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Sarana</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        @if(session('siswa_nis'))
            <a class="nav-link" href="{{ route('siswa.dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        @elseif(auth()->user() && auth()->user()->role === 'admin')
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        @else
            <a class="nav-link" href="{{ route('siswa.dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        @endif
    </li>

    <hr class="sidebar-divider">

    @if(session('siswa_nis'))
        <!-- Siswa Menu -->
        <div class="sidebar-heading">
            MENU SISWA
        </div>
        
        <!-- Nav Item - Input Aspirasi -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('siswa.aspirasi.create') }}">
                <i class="fas fa-fw fa-plus"></i>
                <span>Input Aspirasi</span>
            </a>
        </li>

        <!-- Nav Item - Riwayat Aspirasi -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('siswa.riwayat') }}">
                <i class="fas fa-fw fa-history"></i>
                <span>Riwayat Pengaduan</span>
            </a>
        </li>
    @elseif(auth()->user() && auth()->user()->role === 'admin')
        <!-- Admin Menu -->
        <!-- Nav Item - Data Siswa -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/siswa') }}">
                <i class="fas fa-fw fa-user-graduate"></i>
                <span>Data Siswa</span>
            </a>
        </li>

        <!-- Nav Item - Data Kategori -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/kategori') }}">
                <i class="fas fa-fw fa-list"></i>
                <span>Data Kategori</span>
            </a>
        </li>

        <!-- Nav Item - Data Aspirasi -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/aspirasi') }}">
                <i class="fas fa-fw fa-exclamation-circle"></i>
                <span>Data Aspirasi</span>
            </a>
        </li>
    @else
        <!-- Siswa Menu -->
        <div class="sidebar-heading">
            MENU SISWA
        </div>
        
        <!-- Nav Item - Input Aspirasi -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('siswa.aspirasi.create') }}">
                <i class="fas fa-fw fa-plus"></i>
                <span>Input Aspirasi</span>
            </a>
        </li>

        <!-- Nav Item - Riwayat Aspirasi -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('siswa.riwayat') }}">
                <i class="fas fa-fw fa-history"></i>
                <span>Riwayat Pengaduan</span>
            </a>
        </li>
    @endif

    <hr class="sidebar-divider d-none d-md-block">

    <!-- AKUN Section -->
    <div class="sidebar-heading">
        AKUN
    </div>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>