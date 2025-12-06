<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="./index.html" class="brand-link">
            <img src="{{ asset('adminlte/dist/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">SIMPOL</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="
        @if (auth()->guard('web')->check()) {{ route('admin.dashboard') }}
        @elseif(auth()->guard('dokter')->check())
            {{ route('dokter.dashboard') }}
        @elseif(auth()->guard('pasien')->check())
            {{ route('pasien.dashboard') }}
        @else
            {{ url('/') }} @endif
    "
                        class="nav-link {{ request()->is('admin/dashboard') || request()->is('dokter/dashboard') || request()->is('pasien/dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>
                            Dashboards
                            @if (auth()->guard('pasien')->check())
                                <span class="right badge bg-danger">Pasien</span>
                            @elseif(auth()->guard('dokter')->check())
                                <span class="right badge bg-success">Dokter</span>
                            @elseif(auth()->guard('web')->check())
                                <span class="right badge bg-primary">Admin</span>
                            @endif
                        </p>
                    </a>
                </li>



                <!-- Hanya tampilkan menu Master Data jika admin (guard web) -->
                <!-- Nav Header -->

                <li class="nav-header">
                    Master Data

                </li>
                @auth('web')
                    <!-- Menu Dokter -->
                    <li class="nav-item">
                        <a href="{{ route('admin.dokter.index') }}"
                            class="nav-link {{ request()->is('admin/dokter*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p>Dokter</p>
                        </a>
                    </li>

                    <!-- Menu Pasien -->
                    <li class="nav-item">
                        <a href="{{ route('admin.pasien.index') }}"
                            class="nav-link {{ request()->is('admin/pasien*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Pasien</p>
                        </a>
                    </li>

                    <!-- Menu Poli -->
                    <li class="nav-item">
                        <a href="{{ route('admin.poli.index') }}"
                            class="nav-link {{ request()->is('admin/poli*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-hospital"></i>
                            <p>Poli</p>
                        </a>
                    </li>
                    <!-- Menu Obat -->
                    <li class="nav-item">
                        <a href="{{ route('admin.obat.index') }}"
                            class="nav-link {{ request()->is('admin/obat*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-capsule-pill"></i>
                            <p>Obat</p>
                        </a>
                    </li>
                @endauth

                @auth('dokter')
                    <!-- Guard dokter -->
                    <!-- Menu Khusus Dokter -->
                    <li class="nav-item">
                        <a href="{{ route('dokter.jadwal.index') }}"
                            class="nav-link {{ request()->is('dokter/jadwal*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar3"></i>
                            <p>Jadwal Periksa</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.memeriksa.index') }}"
                            class="nav-link {{ request()->is('dokter/memeriksa*') ? 'active' : '' }}">
                            <i class="nav-icon  bi bi-person-hearts"></i>
                            <p>Memeriksa pasien</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.riwayat-periksa.index') }}"
                            class="nav-link {{ request()->is('dokter/riwayat*') ? 'active' : '' }}">
                            <i class="nav-icon  bi bi-arrow-clockwise"></i>
                            <p>Riwayat Periksa</p>
                        </a>
                    </li>
                @endauth
                @auth('pasien')
                    <!-- Guard pasien -->
                    <!-- Menu Khusus Pasien -->
                    <li class="nav-item">
                        <a href="{{ route('pasien.daftar-poli.index') }}"
                            class="nav-link {{ request()->is('pasien/booking*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-plus-fill"></i>
                            <p>Daftar Poli</p>
                        </a>
                    </li>
                @endauth
            </ul>
        </nav>
    </div>
</aside>
