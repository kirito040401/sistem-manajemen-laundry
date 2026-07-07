@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">

            <div class="col-md-6 col-sm-12">

                <div class="title">
                    <h4>Report Transaksi Bulanan</h4>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Home</a>
                        </li>

                        <li class="breadcrumb-item active">
                            Report Transaksi Bulanan
                        </li>
                    </ol>
                </nav>

            </div>

        </div>
    </div>

    <div class="card-box mb-30">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="card-title mb-0">
                Report Transaksi Pegawai Per Bulan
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
                    <label>Bulan</label>
                    <select class="form-control" id="bulan">

                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor

                    </select>
                </div>

                <div class="col-md-2">
                    <label>Tahun</label>
                    <select class="form-control" id="tahun">

                        @for ($i = date('Y'); $i >= 2023; $i--)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor

                    </select>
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

                        <th>Bulan</th>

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

                    url: "{{ route('report-bulanan.get') }}",

                    data: function(d) {

                        d.bulan = $("#bulan").val();
                        d.tahun = $("#tahun").val();
                        d.cabang = $("#filter_cabang").val();

                    }

                },

                columns: [

                    {
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'bulan'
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

                    if (setting.json) {

                        total = setting.json.grand_total ?? 0;

                    }

                    $("#grandTotal").html(

                        "Rp " + Number(total).toLocaleString("id-ID")

                    );

                    $("#footerTotal").html(

                        "Rp " + Number(total).toLocaleString("id-ID")

                    );

                }

            });

            $('#btnFilter').click(function() {

                table.ajax.reload();

            });

            // $('#btnExcel').click(function() {

            //     window.location =
            //         "{{ route('report.excel') }}" +

            //         "?tanggal_awal=" + $('#tanggal_awal').val() +

            //         "&tanggal_akhir=" + $('#tanggal_akhir').val() +

            //         "&cabang=" + $('#filter_cabang').val();

            // });

            $('#btnPdf').click(function() {

                let bulan = $("#bulan").val();

                let tahun = $("#tahun").val();

                let cabang = $("#filter_cabang").val();

                if (bulan == '' || tahun == '') {

                    alert('Silakan pilih bulan dan tahun.');

                    return;

                }

                window.open(

                    "{{ route('cetak.pdf-bulanan') }}" +
                    "?bulan=" + bulan +
                    "&tahun=" + tahun +
                    "&cabang=" + cabang,

                    "_blank"

                );

            });

        });
    </script>
@endsection
