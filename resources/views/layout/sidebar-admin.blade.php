<!-- ==========================================
         START: Sidebar Component
         ========================================== -->
<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
     <a href="{{ route('admin.dashboard')}}" class="sidebar-brand">
        <i class="bi bi-kanban-fill"></i>
        <span>KerjaKu</span>
     </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>
            <!-- Dashboard -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route ('admin.dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : ''}}"
                       id="menu-overview" title="Dashboard">
                       <i class="bi bi-grid-fill"></i>
                       <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <!-- Data Divisi -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route ('admin.divisi.index')}}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.divisi.*') ? 'active' : ''}}"
                    id="menu-divisi" title="Data Divisi">
                    <i class="bi bi-diagram-3"></i>
                    <span>Data Divisi</span>
                    </a>
                </li>
            </ul>

            <!-- Data Tugas -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route ('admin.tugas.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.tugas.*') ? 'active' : '' }}"
                    id="menu-tugas" title="Data Tugas">
                    <i class="bi bi-list-task"></i>
                    <span>Data Tugas</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
        <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Administrator" class="sidebar-profile-img"
            onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">Administrator</div>
            <div class="sidebar-profile-email">admin@email.com</div>
        </div>
    </div>
</div>
<!-- ==========================================
         END: Sidebar Component
         ========================================== -->