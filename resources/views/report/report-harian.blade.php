@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">

            <div class="col-md-6 col-sm-12">

                <div class="title">
                    <h4>Report Transaksi Harian</h4>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Home</a>
                        </li>

                        <li class="breadcrumb-item active">
                            Report Transaksi Harian
                        </li>
                    </ol>
                </nav>

            </div>

        </div>
    </div>

    <div class="card-box mb-30">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="card-title mb-0">
                Report Transaksi Pegawai Per Hari
            </h4>

            <div>

                <button class="btn btn-success" id="btnExcel">
                    <i class="fa fa-file-excel-o"></i>
                    Export Excel
                </button>

                <button class="btn btn-danger" id="btnPdf">
                    <i class="fa fa-file-pdf-o"></i>
                    Export PDF
                </button>

            </div>

        </div>

        <div class="card-body border-bottom">

            <div class="row">

                <div class="col-md-3">

                    <label>Cabang Laundry</label>

                    <select class="form-control" id="filter_cabang">

                        <option value="">Semua Cabang</option>

                        @foreach ($cabang as $item)
                            <option value="{{ $item->id }}">

                                {{ $item->nama_cabang }}

                            </option>
                        @endforeach

                    </select>

                </div>

                <div class="col-md-2">

                    <label>Dari Tanggal</label>

                    <input type="date" class="form-control" id="tanggal_awal">

                </div>

                <div class="col-md-2">

                    <label>Sampai Tanggal</label>

                    <input type="date" class="form-control" id="tanggal_akhir">

                </div>

                <div class="col-md-2">

                    <label>&nbsp;</label>

                    <button class="btn btn-primary btn-block" id="btnFilter">

                        <i class="fa fa-search"></i>

                        Filter

                    </button>

                </div>

                <div class="col-md-3">

                    <div class="alert alert-primary mb-0">

                        <strong>Total Pendapatan</strong>

                        <h4 class="mb-0" id="grandTotal">

                            Rp 0

                        </h4>

                    </div>

                </div>

            </div>

        </div>

        <div class="pb-20">

            <table class="table table-striped table-bordered nowrap" width="100%" id="tableReport">

                <thead>

                    <tr>

                        <th width="5%">No</th>

                        <th>Tanggal</th>

                        <th>Cabang Laundry</th>

                        <th>Pegawai</th>

                        <th>Jumlah Transaksi</th>

                        <th>Total Pendapatan</th>

                    </tr>

                </thead>

                <tfoot>

                    <tr>

                        <th colspan="5" class="text-right">

                            Grand Total

                        </th>

                        <th id="footerTotal">

                            Rp 0

                        </th>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

    @include('componets.footer')
@endsection

@section('js')
    <script>
        $(function() {

            var table = $('#tableReport').DataTable({

                processing: true,

                serverSide: true,

                deferLoading: 0,

                ajax: {

                    url: "{{ route('report.get') }}",

                    data: function(d) {

                        d.cabang = $("#filter_cabang").val();

                        d.tanggal_awal = $("#tanggal_awal").val();

                        d.tanggal_akhir = $("#tanggal_akhir").val();

                    }

                },

                columns: [

                    {
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'tanggal'
                    },

                    {
                        data: 'nama_cabang'
                    },

                    {
                        data: 'pegawai'
                    },

                    {
                        data: 'jumlah_transaksi'
                    },

                    {
                        data: 'total_pendapatan'
                    }

                ],

                drawCallback: function(setting) {

                    let total = 0;

                    if (setting.json != null) {

                        total = setting.json.grand_total ?? 0;

                    }

                    $('#grandTotal').html(

                        "Rp " +

                        Number(total).toLocaleString('id-ID')

                    );

                    $('#footerTotal').html(

                        "Rp " +

                        Number(total).toLocaleString('id-ID')

                    );

                }

            });

            $('#btnFilter').click(function() {

                table.ajax.reload();

            });

            $('#btnExcel').click(function() {

                window.location =
                    "{{ route('report.excel') }}" +

                    "?tanggal_awal=" + $('#tanggal_awal').val() +

                    "&tanggal_akhir=" + $('#tanggal_akhir').val() +

                    "&cabang=" + $('#filter_cabang').val();

            });

            $('#btnPdf').click(function() {

                let tanggal_awal = $('#tanggal_awal').val();
                let tanggal_akhir = $('#tanggal_akhir').val();
                let cabang = $('#filter_cabang').val();

                if (tanggal_awal == '' || tanggal_akhir == '') {

                    alert('Silakan pilih tanggal terlebih dahulu.');

                    return;
                }

                window.open(
                    "{{ route('cetak.pdf') }}" +
                    "?tanggal_awal=" + tanggal_awal +
                    "&tanggal_akhir=" + tanggal_akhir +
                    "&cabang=" + cabang,
                    "_blank"
                );

            });

        });
    </script>
@endsection
