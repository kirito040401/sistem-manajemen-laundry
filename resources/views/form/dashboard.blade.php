@extends('index')

@section('content')
    <style>
        .dashboard-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: .3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #fff;
        }

        .welcome-box {
            background: linear-gradient(135deg, #5671b9, #082e60);
            border-radius: 25px;
            color: white;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(8, 46, 96, .2);
        }

        .welcome-box img {
            max-width: 220px;
        }

        .user-avatar {
            width: 220px;
            height: 220px;
            border-radius: 30%;
            object-fit: cover;
            background: rgba(255, 255, 255, .15);
            border: 4px solid rgba(255, 255, 255, .2);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
            transition: .3s;
        }

        .user-avatar:hover {
            transform: scale(1.05);
        }

        .profile-info span {
            display: inline-block;
            background: rgba(255, 255, 255, .12);
            padding: 8px 14px;
            border-radius: 30px;
            margin-right: 8px;
            margin-top: 10px;
            font-size: 13px;
        }

        .btn-update-profile {
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-update-profile:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 255, 255, .25);
        }

        .welcome-image {
            max-width: 280px;
            background: rgb(255, 255, 255);
            border-radius: 28px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
            transition: .4s;
        }

        .welcome-image:hover {
            transform: scale(1.05);
        }

        @media (max-width:768px) {

            .welcome-box {
                text-align: center;
            }

            .profile-info span {
                display: block;
                margin-bottom: 10px;
            }

            .user-avatar {
                margin: auto;
            }

            .welcome-image {
                margin-top: 20px;
                max-width: 150px;
            }

        }

        .stat-title {
            font-size: 14px;
            color: #888;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
        }

        .table thead th {
            background: #03103a;
            color: white;
            border: none;
        }

        .badge-tunai {
            background: #28a745;
            color: white;
            padding: 7px 12px;
            border-radius: 20px;
        }

        .badge-nontunai {
            background: #007bff;
            color: white;
            padding: 7px 12px;
            border-radius: 20px;
        }

        @media(max-width:768px) {

            .welcome-box {
                text-align: center;
            }

            .welcome-box img {
                max-width: 150px;
                margin-top: 20px;
            }

            .stat-value {
                font-size: 22px;
            }

        }
    </style>

    <div class="pd-ltr-20">

        <!-- Welcome -->
        <div class="welcome-box pd-30 mb-30">
            <div class="row align-items-center">

                <!-- Profile User -->
                <div class="col-lg-8">
                    <div class="d-flex align-items-center flex-wrap">

                        <!-- Avatar -->
                        <div class="mr-4 mb-3">
                            @if (Auth::user()->photo_user && Storage::disk('public')->exists('user/' . Auth::user()->photo_user))
                                <img src="{{ asset('storage/user/' . Auth::user()->photo_user) }}" class="user-avatar">
                            @else
                                <div class="user-avatar d-flex align-items-center justify-content-center">
                                    <i class="icon-copy dw dw-user1"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Info User -->
                        <div>
                            <h3 class="mb-1 text-white">
                                Selamat Datang, {{ Auth::user()->name }} 👋
                            </h3>

                            <p class="mb-1 text-light">
                                Sistem Manajemen Laundry
                            </p>

                            <div class="profile-info">
                                <span>
                                    <i class="icon-copy dw dw-user"></i>
                                    {{ Auth::user()->username }}
                                </span>

                                <span>
                                    <i class="icon-copy dw dw-email"></i>
                                    {{ Auth::user()->email }}
                                </span>

                                <span>
                                    <i class="icon-copy dw dw-calendar1"></i>
                                    {{ date('d F Y') }}
                                </span>
                            </div>

                            <div class="mt-3">
                                <a href="{{ route('profile.show-all') }}" class="btn btn-light btn-update-profile mr-2">
                                    <i class="icon-copy dw dw-edit2"></i>
                                    Update Profile
                                </a>
                                <a href="{{ url('logout') }}" class="btn btn-light btn-update-profile">
                                    <i class="icon-copy dw dw-logout"></i>
                                    Logout
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Banner -->
                <div class="col-lg-4 text-center">
                    <img src="{{ asset('backend/vendors/images/logo_laundry.png') }}" class="welcome-image">
                </div>

            </div>
        </div>


        <!-- Statistik -->
        <div class="row">

            @if (auth()->user()->level == 0)
                {{-- Total Pelanggan --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-primary">
                                <i class="icon-copy dw dw-user1"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Total Pelanggan
                                </div>

                                <div class="stat-value">
                                    {{ $totalPelanggan }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Total Cucian --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-info">
                                <i class="fa fa-tshirt"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Total Cucian
                                </div>

                                <div class="stat-value">
                                    {{ $totalCucian }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Cucian Proses --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-warning">
                                <i class="icon-copy ion-tshirt-outline"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Cucian Proses
                                </div>

                                <div class="stat-value">
                                    {{ $cucianProses }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Cucian Selesai --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-success">
                                <i class="icon-copy dw dw-check"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Cucian Selesai
                                </div>

                                <div class="stat-value">
                                    {{ $cucianSelesai }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Total Transaksi --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-secondary">
                                <i class="icon-copy dw dw-money-2"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Total Transaksi
                                </div>

                                <div class="stat-value">
                                    {{ $totalTransaksi }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Total Pendapatan --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-danger">
                                <i class="icon-copy dw dw-wallet"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Total Pendapatan
                                </div>

                                <div class="stat-value">
                                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @else
                {{-- Header Cabang --}}
                @if (!in_array(auth()->user()->level, [0, 2]))
                    <div class="col-12 mb-30">
                        <div class="card dashboard-card">
                            <div class="card-body text-center">

                                <h4 class="mb-0">
                                    Statistik Cabang
                                    <span class="text-primary">
                                        {{ auth()->user()->cabanglandry->nama_cabang }}
                                    </span>
                                </h4>

                            </div>
                        </div>
                    </div>
                @endif

                {{-- Pelanggan Cabang --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-primary">
                                <i class="icon-copy dw dw-user1"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Pelanggan Cabang
                                </div>

                                <div class="stat-value">
                                    {{ $totalPelanggan }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Cucian Cabang --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-info">
                                <i class="fa fa-tshirt"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Cucian Cabang
                                </div>

                                <div class="stat-value">
                                    {{ $totalCucian }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Cucian Proses --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-warning">
                                <i class="icon-copy ion-tshirt-outline"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Cucian Proses
                                </div>

                                <div class="stat-value">
                                    {{ $cucianProses }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Cucian Selesai --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-success">
                                <i class="icon-copy dw dw-check"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Cucian Selesai
                                </div>

                                <div class="stat-value">
                                    {{ $cucianSelesai }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Transaksi Cabang --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-secondary">
                                <i class="icon-copy dw dw-money-2"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Transaksi Cabang
                                </div>

                                <div class="stat-value">
                                    {{ $totalTransaksi }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Pendapatan Cabang --}}
                <div class="col-xl-4 col-md-6 mb-30">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-danger">
                                <i class="icon-copy dw dw-wallet"></i>
                            </div>

                            <div class="ml-3">
                                <div class="stat-title">
                                    Pendapatan Cabang
                                </div>

                                <div class="stat-value">
                                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

        </div>

        <div class="row">

            <!-- Grafik Harian -->
            <div class="col-lg-6 mb-30">

                <div class="card-box pd-20">
                    <h5 class="mb-20">
                        Transaksi Harian (7 Hari Terakhir)
                    </h5>

                    <div style="height:320px">
                        <canvas id="chartHarian"></canvas>
                    </div>
                </div>

            </div>

            <!-- Grafik Bulanan -->
            <div class="col-lg-6 mb-30">

                <div class="card-box pd-20">
                    <h5 class="mb-20">
                        Transaksi Bulanan
                    </h5>

                    <div style="height:320px">
                        <canvas id="chartBulanan"></canvas>
                    </div>
                </div>

            </div>

        </div>
        <!-- Transaksi Terbaru -->
        <div class="card-box mb-30">

            <div class="pd-20">
                <h4>
                    Transaksi Terbaru
                </h4>
            </div>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Pembayaran</th>
                            <th>Total Bayar</th>
                            <th>Tanggal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transaksiTerbaru as $item)
                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->kode_transaksi }}
                                </td>

                                <td>
                                    {{ $item->cucian->pelanggan->nama_pelanggan }}
                                </td>

                                <td>

                                    @if ($item->status_transaksi == 'tunai')
                                        <span class="badge-tunai">
                                            Tunai
                                        </span>
                                    @else
                                        <span class="badge-nontunai">
                                            Non Tunai
                                        </span>
                                    @endif

                                </td>

                                <td>
                                    Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->created_at->format('d-m-Y') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @include('componets.footer')

    </div>
@endsection

@section('js')
    <script>
        $(function() {

            // ================= HARIAN =================
            new Chart(document.getElementById('chartHarian'), {

                type: 'line',

                data: {

                    labels: [
                        @foreach ($transaksiHarian as $item)
                            "{{ \Carbon\Carbon::parse($item->tanggal)->format('d M') }}",
                        @endforeach
                    ],

                    datasets: [{
                        label: 'Pendapatan Harian',
                        data: [
                            @foreach ($transaksiHarian as $item)
                                {{ $item->nominal }},
                            @endforeach
                        ],
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78,115,223,.15)',
                        borderWidth: 3,
                        fill: true,
                        tension: .4
                    }]
                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    scales: {

                        y: {

                            min: 100000,
                            max: 500000,

                            ticks: {

                                stepSize: 100000,

                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }

                            }

                        }

                    },

                    plugins: {

                        tooltip: {

                            callbacks: {

                                label: function(context) {
                                    return 'Rp ' + context.raw.toLocaleString('id-ID');
                                }

                            }

                        }

                    }

                }

            });



            // ================= BULANAN =================
            new Chart(document.getElementById('chartBulanan'), {

                type: 'bar',

                data: {

                    labels: [
                        @foreach ($transaksiBulanan as $item)
                            "{{ \Carbon\Carbon::create()->month($item->bulan)->translatedFormat('M') }}",
                        @endforeach
                    ],

                    datasets: [{

                        label: 'Pendapatan Bulanan',

                        data: [
                            @foreach ($transaksiBulanan as $item)
                                {{ $item->nominal }},
                            @endforeach
                        ],

                        backgroundColor: '#1cc88a',
                        borderRadius: 10

                    }]

                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    scales: {

                        y: {

                            min: 1000000,
                            max: 10000000,

                            ticks: {

                                stepSize: 1000000,

                                callback: function(value) {

                                    return 'Rp ' + value.toLocaleString('id-ID');

                                }

                            }

                        }

                    },

                    plugins: {

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    return 'Rp ' + context.raw.toLocaleString('id-ID');

                                }

                            }

                        }

                    }

                }

            });

        });
    </script>
@endsection
