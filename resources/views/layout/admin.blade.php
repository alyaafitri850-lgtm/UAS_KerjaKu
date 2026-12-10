<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - KerjaKu</title>

    <!-- SEO Optimization -->
    <meta name="description" content="Admin Sistem Manajemen Tugas Karyawan Kerjaku">
    <meta name="author" content="Admin KerjaKu">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assetsAdmin/images/favicon.ico') }}">

    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">
    @stack('styles')
</head>

<body>

    @include('layout.sidebar-admin')

    <!-- ==========================================
            START: Main Content Area
            ========================================== -->
    <div class="main-wrapper">

        <!-- START: Top Navbar Component -->
        <header class="navbar-custom">
            <div class="navbar-left">
                <!-- Desktop sidebar toggle (visible on large screens only) -->
                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                    id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>
                <!-- Mobile sidebar toggle -->
                <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>
                <!-- Quick Actions Dropdown -->
                <div class="dropdown ms-2">
                    <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                    id="quick-action-dropdown">
                    <i class="bi bi-plus-lg"></i>
                    <span>Create</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-quick-action" aria-labelledby="quick-action-dropdown">
                        <li class="dropdown-header">Pintasan KerjaKu</li>
                        <li><a class="dropdown-item" href="{{ route('admin.divisi.index') }}"><i class="bi bi-diagram-3"></i> Data Divisi</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.tugas.index') }}"><i class="bi bi-list-task"></i> Data Tugas</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    </ul>
                </div>
            </div>

            <!-- Mid navbar: search pill -->
            <div class="navbar-search-wrapper">
                <input type="text" class="navbar-search-input" placeholder="Cari tugas atau divisi di KerjaKu..." id="main-search">
                <button class="navbar-search-btn" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <!-- Right actions -->
             <div class="navbar-actions">
                <!-- Fullscreen Toggle -->
                <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen">
                    <i class="bi bi-arrows-fullscreen"></i>
                </button>
                <div class="dropdown">
                    <button class="navbar-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" id="btn-notifications" data-bs-auto-close="outside">
                    <i class="bi bi-bell"></i>
                    <span class="navbar-action-badge"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0"
                        aria-labelledby="btn-notifications">
                        <div class="notification-header">
                            <h6 class="notifications-title">Notifikasi</h6>
                            <button class="btn-clear-all" type="button">Tandai dibaca</button>
                        </div>
                        <div class="notification-list">
                            <a href="{{ route('admin.tugas.index') }}" class="notification-item">
                                <div class="notification-icon bg-primary text-white">
                                    <i class="bi bi-list-task"></i>
                                </div>
                                <div class="notification-content">
                                    <p class="notification-text">Cek Pembaruan <strong>Data Tugas</strong></p>
                                    <span class="notification-time">KerjaKu</span>
                                </div>
                                <span class="notification-unread-dot"></span>
                            </a>
                           <a href="{{ route('admin.divisi.index') }}" class="notification-item">
                                <div class="notification-icon bg-success text-white">
                                    <i class="bi bi-diagram-3"></i>
                                </div>
                                <div class="notification-content">
                                    <p class="notification-text">Kelola daftar <strong>Divisi</strong></p>
                                    <span class="notification-time">KerjaKu</span>
                                </div>
                            </a>
                        </div>
                        <a href="{{ route('admin.tugas.index') }}" class="notification-footer">Lihat Semua Tugas</a>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="dropdown ms-2">
                    <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" id="profile-dropdown">
                    <img src="{{ asset('assetsAdmin/images/avatar.png')}}" alt="Profile Image" class="navbar-profile-img"
                        onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                        <li class="dropdown-header">Halo, Admin KerjaKu!</li>
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.divisi.index') }}"><i class="bi bi-diagram-3"></i> Data Divisi</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.tugas.index') }}"><i class="bi bi-list-task"></i> Data Tugas</a></li>
                    </ul>
                </div>
             </div>
        </header>
        <!-- END: Top Navbar Component -->
        
        <!-- START: Page Header Banner  -->
        <div class="page-header">
            <div>
                <h1 class="page-title">@yield('title')</h1>
                <p class="page-subtitle">@yield('subtitle')</p>
            </div>
        </div>
        <!-- END: Page Header Banner -->

        <!-- START: Blank Page Content Area -->
        <div class="card p-4 border-light shadow-sm">
            @yield('content')
        </div>
        <!-- END: Blank Page Content Area -->

        <!-- START: Footer Component -->
        <footer class="footer-custom">
            <div class="footer-left">
                <span class="footer-logo">
                    <i class="bi bi-kanban-fill"></i> KerjaKu
                </span>
                <span class="footer-separator">|</span>
                <span class="footer-copy">&copy; 2026 KerjaKu - Sistem Manajemen Tugas Karyawan</span>
            </div>
            <div class="footer-right">
                <ul>
                    <li><a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard</a></li>
                    <li><a href="{{ route('admin.divisi.index') }}" class="footer-link">Divisi</a></li>
                    <li><a href="{{ route('admin.tugas.index') }}" class="footer-link">Tugas</a></li>
                </ul>
            </div>
        </footer>
        <!-- END: Footer Component -->

    </div>
    <!-- ==========================================
         END: Main Content Area
         ========================================== -->

    <!-- Local Third-Party Libraries Script dependencies -->
    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Local dashboard interactions controller -->
    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>
    @stack('scripts')
</body>

</html>