<style>
    /* ===== BRAND ===== */
    .brand-logo {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 140px;
        padding: 15px 10px;
        background: #03103a;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .brand-logo .dark-logo,
    .brand-logo .light-logo {
        width: 70px;
        height: auto;
        display: block;
        border-radius: 10px;
    }

    .brand-title {
        text-align: center;
        margin-top: 8px;
    }

    .brand-title h6 {
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 3px;
    }

    .brand-title small {
        display: block;
        color: #c7d0e0;
        font-size: 11px;
        line-height: 1.4;
    }

    .close-sidebar {
        position: absolute;
        top: 15px;
        right: 15px;
    }

    /* ===== MENU ===== */
    .menu-block {
        height: calc(100dvh - 140px);
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 40px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
    }

    .menu-block::-webkit-scrollbar {
        width: 5px;
    }

    .menu-block::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .25);
        border-radius: 10px;
    }

    .sidebar-menu {
        padding-bottom: env(safe-area-inset-bottom);
    }

    .sidebar-menu ul {
        margin-bottom: 0;
    }

    .sidebar-menu ul li:last-child {
        margin-bottom: 80px;
    }

    .sidebar-small-cap {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 10px 18px;
        margin-top: 10px;
    }

    .sidebar-menu ul li a {
        border-radius: 12px;
        margin: 3px 10px;
        transition: .3s;
    }

    .sidebar-menu ul li a:hover {
        background: rgba(255, 255, 255, .08);
        transform: translateX(3px);
    }

    .sidebar-menu ul li a .micon {
        width: 40px;
        text-align: center;
    }

    .dropdown-divider {
        border-top: 1px solid rgba(255, 255, 255, .08);
        margin: 15px;
    }

    /* ===== MOBILE ===== */
    @media (max-width:991px) {

        .left-side-bar {
            height: 100dvh !important;
        }

        .brand-logo {
            min-height: 110px;
            padding: 10px;
        }

        .brand-logo .dark-logo,
        .brand-logo .light-logo {
            width: 55px;
        }

        .brand-title {
            margin-top: 8px;
        }

        .brand-title h6 {
            font-size: 12px;
        }

        .brand-title small {
            font-size: 9px;
        }

        .menu-block {
            height: calc(100dvh - 110px);
            padding-bottom: 100px;
        }

        .sidebar-menu ul li:last-child {
            margin-bottom: 100px;
        }

        .sidebar-small-cap {
            font-size: 11px;
            padding-left: 15px;
        }

        .sidebar-menu ul li a {
            margin: 2px 8px;
        }

        .sidebar-menu ul li a .micon {
            width: 35px;
        }

        .sidebar-menu ul li a .mtext {
            font-size: 14px;
        }
    }
</style>

<!-- ===== BRAND ===== -->
<div class="brand-logo">
    <a href="{{ url('/') }}">
        <img src="{{ asset('backend/vendors/images/logo1.png') }}" class="dark-logo" alt="Logo">
        <img src="{{ asset('backend/vendors/images/logo1.png') }}" class="light-logo" alt="Logo">
    </a>

    <div class="brand-title">
        <h6>Sistem Manajemen Laundry</h6>
        <small>Solusi Digital Technology (SDT)</small>
    </div>

    <div class="close-sidebar" data-toggle="left-sidebar-close">
        <i class="ion-close-round"></i>
    </div>
</div>

<!-- ===== MENU ===== -->
<div class="menu-block customscroll">
    <div class="sidebar-menu">
        <ul id="accordion-menu">

            <li>
                <a href="{{ url('/') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-house-1"></span>
                    <span class="mtext">Dashboard</span>
                </a>
            </li>

            @canAccess('halaman.master')
            <li>
                <div class="dropdown-divider"></div>
            </li>
            <li>
                <div class="sidebar-small-cap">DATA MASTER</div>
            </li>
            @endcanAccess
            @canAccess('sidebar.pelanggan')
            <li>
                <a href="{{ url('pelanggan/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-user1"></span>
                    <span class="mtext">Data Pelanggan</span>
                </a>
            </li>
            @endcanAccess
            @canAccess('sidebar.list-pakaian')
            <li>
                <a href="{{ url('list-pakaian/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-list3"></span>
                    <span class="mtext">List Pakaian</span>
                </a>
            </li>
            @endcanAccess
            @canAccess('sidebar.paket-cucian')
            <li>
                <a href="{{ url('paket-cucian/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-clipboard1"></span>
                    <span class="mtext">Paket Cucian</span>
                </a>
            </li>
            @endcanAccess
            @canAccess('sidebar.pesanan_plus')
            <li>
                <a href="{{ url('pesanan-plus/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon fi-plus"></span>
                    <span class="mtext">Pesanan Tambahan</span>
                </a>
            </li>
            @endcanAccess
            @canAccess('sidebar.cabang')
            <li>
                <a href="{{ url('cabang/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-add-file"></span>
                    <span class="mtext">Cabang Toko</span>
                </a>
            </li>
            @endcanAccess
            @canAccess('sidebar.cucian')
            <li>
                <div class="dropdown-divider"></div>
            </li>

            <li>
                <div class="sidebar-small-cap">CUCIAN</div>
            </li>
            <li>
                <a href="{{ url('cucian/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon fa fa-tshirt"></span>
                    <span class="mtext">Data Cucian</span>
                </a>
            </li>
            @endcanAccess

            @canAccess('halaman.keuangan')
            <li>
                <div class="dropdown-divider"></div>
            </li>

            <li>
                <div class="sidebar-small-cap">KEUANGAN</div>
            </li>
            @endcanAccess
            @canAccess('sidebar.transaksi')
            <li>
                <a href="{{ url('transaksi/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-money-2"></span>
                    <span class="mtext">Data Transaksi</span>
                </a>
            </li>
            @endcanAccess
            @canAccess('halaman.user')
            <li>
                <div class="dropdown-divider"></div>
            </li>
            <li>
                <div class="sidebar-small-cap">User</div>
            </li>
            @endcanAccess
            <li>
                @canAccess('sidebar.pegawai')
                <a href="{{ url('pegawai/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-money-2"></span>
                    <span class="mtext">Pegawai</span>
                </a>
                @endcanAccess
                @canAccess('sidebar.peran')
                <a href="{{ url('role/show-all') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-filter1"></span>
                    <span class="mtext">Role Pegawai</span>
                </a>
                @endcanAccess
            </li>
            @canAccess('sidebar.setting')
            <li>
                <a href="{{ url('/') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-settings1"></span>
                    <span class="mtext">Pengaturan</span>
                </a>
            </li>
            @endcanAccess
            @canAccess('halaman.laporan')
            <li>
                <div class="dropdown-divider"></div>
            </li>
            <li>
                <div class="sidebar-small-cap">laporan</div>
            </li>
            @endcanAccess
            <li>
                @canAccess('sidebar.report-harian')
                <a href="{{ url('/') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-money-2"></span>
                    <span class="mtext">Harian</span>
                </a>
                @endcanAccess
                @canAccess('sidebar.report-bulanan')
                <a href="{{ url('/') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-filter1"></span>
                    <span class="mtext">Bulanan</span>
                </a>
                @endcanAccess
                @canAccess('sidebar.report-tahunan')
                <a href="{{ url('/') }}" class="dropdown-toggle no-arrow">
                    <span class="micon dw dw-filter1"></span>
                    <span class="mtext">Tahunan</span>
                </a>
                @endcanAccess
            </li>
        </ul>
    </div>
</div>
