@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data Form Transaksi</h4>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ '/' }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Data Form Transaksi
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="card-box mb-30">

        {{-- Header --}}
        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="card-title mb-0">
                Daftar Transaksi
            </h4>

            {{-- @canAccess('transaksi.simpan')
        <button class="btn btn-primary create-transaksi">
            <i class="fa fa-plus"></i>
            Tambah Data
        </button>
        @endcanAccess --}}

        </div>

        {{-- Filter --}}
        <div class="card-body border-bottom">

            <div class="row">

                <div class="col-md-3 mb-3">
                    <label>Level</label>

                    <select id="filter_level" class="form-control">
                        <option value="" readonly>Pilih Level</option>
                        <option value="0">Super Admin</option>
                        <option value="1">Pegawai</option>
                        <option value="2">Admin</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3" id="divCabang" style="display:none;">

                    <label>Cabang Laundry</label>

                    <select id="filter_cabang" class="form-control">

                        <option value="" readonly>Pilih Cabang</option>

                        @foreach ($cabang as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach

                    </select>

                </div>

                <div class="col-md-2 mb-3">

                    <label>Dari Tanggal</label>

                    <input type="date" id="tanggal_awal" class="form-control">

                </div>

                <div class="col-md-2 mb-3">

                    <label>Sampai Tanggal</label>

                    <input type="date" id="tanggal_akhir" class="form-control">

                </div>

                <div class="col-md-2 mb-3 d-flex align-items-end">

                    <button class="btn btn-primary btn-block" id="btnFilter">

                        <i class="fa fa-search"></i>
                        Filter

                    </button>

                </div>

            </div>

        </div>

        {{-- Table --}}
        <div class="pb-20">

            <table class="table stripe hover nowrap" id="transaksi">

                <thead>

                    <tr>

                        <th class="table-plus datatable-nosort">
                            No
                        </th>

                        <th>Kode Transaksi</th>

                        <th>Nama Pelanggan</th>

                        <th>Status Transaksi</th>

                        <th>Total Bayar</th>

                        {{-- <th>Penginput</th> --}}

                        <th class="datatable-nosort">
                            Action
                        </th>

                    </tr>

                </thead>

            </table>

        </div>

    </div>

    @include('form.transaksi.input-all')

    @include('componets.footer')
@endsection

@section('js')
    <script>
        $(document).ready(function() {

            var table = $('#transaksi').DataTable({

                processing: true,
                serverSide: true,
                deferLoading: 0,

                order: [
                    [1, 'desc']
                ],

                ajax: {
                    url: "{{ route('transaksi.get') }}",
                    data: function(d) {

                        d.level = $('#filter_level').val();
                        d.cabang = $('#filter_cabang').val();
                        d.tanggal_awal = $('#tanggal_awal').val();
                        d.tanggal_akhir = $('#tanggal_akhir').val();

                    }
                },

                columns: [

                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },

                    {
                        data: 'kode_transaksi',
                        name: 'kode_transaksi'
                    },

                    {
                        data: 'pelanggan',
                        name: 'pelanggan'
                    },

                    {
                        data: 'status_transaksi',
                        name: 'status_transaksi'
                    },

                    {
                        data: 'total_bayar',
                        name: 'total_bayar'
                    },

                    {
                        data: 'action',
                        searchable: false,
                        orderable: false
                    }

                ]

            });

            $('#btnFilter').click(function() {

                table.ajax.reload();

            });

            $('#filter_level').change(function() {

                if ($(this).val() == '1') {

                    $('#divCabang').show();

                } else {

                    $('#divCabang').hide();

                    $('#filter_cabang').val('');

                }

            });

            // ================= TAMBAH TRANSAKSI =================
            $(document).on('click', '.create-transaksi', function() {

                $('#modalTransaksiTitle').text('Tambah Transaksi');

                $('#transaksiForm')[0].reset();

                $('#transaksiId').val('');
                $('#cucian_id').val('');
                $('#detail_transaksi').html('');

                // kode transaksi otomatis
                let now = new Date();

                let kode =
                    'TRX' +
                    now.getFullYear() +
                    ('0' + (now.getMonth() + 1)).slice(-2) +
                    ('0' + now.getDate()).slice(-2) +
                    ('0' + now.getHours()).slice(-2) +
                    ('0' + now.getMinutes()).slice(-2) +
                    ('0' + now.getSeconds()).slice(-2);

                $('#kode_transaksi').val(kode);

                $('#TransaksiModal').modal('show');

            });


            // ================= PILIH CUCIAN =================
            $('#pelanggan_id').change(function() {

                let cucian_id = $(this).val();

                if (cucian_id == '') return;

                $.ajax({

                    url: "/transaksi/get-cucian/" + cucian_id,
                    type: "GET",

                    success: function(response) {

                        if (response.status != 200) {

                            Swal.fire(
                                'Warning',
                                'Data tidak ditemukan',
                                'warning'
                            );

                            return;
                        }

                        let cucian = response.cucian;

                        $('#cucian_id').val(cucian.id);

                        $('#tanggal_masuk').val(cucian.tanggal_masuk);

                        $('#tanggal_keluar').val(
                            cucian.tanggal_keluar ?? '-'
                        );

                        $('#paket_cucian').val(
                            cucian.paket_cucian ?
                            cucian.paket_cucian.nama_paket :
                            '-'
                        );

                        $('#pesanan_plus').val(
                            cucian.pesanan_plus ?
                            cucian.pesanan_plus.nama_pesanan_plus :
                            '-'
                        );

                        $('#berat_pakaian').val(
                            cucian.berat_pakaian + ' Kg'
                        );

                        $('#total_bayar').val(
                            parseFloat(cucian.total_harga)
                            .toLocaleString('id-ID')
                        );

                        $('#total_bayar_hidden').val(
                            cucian.total_harga
                        );

                        let html = '';

                        $.each(cucian.detail_cucian, function(i, item) {

                            html += `
                        <tr>
                            <td>${item.list_cucian.nama_list}</td>
                            <td>${item.jumlah_pakaian}</td>
                        </tr>
                    `;

                        });

                        $('#detail_transaksi').html(html);

                    }

                });

            });

            $(document).on('click', '.edit-transaksi', function() {

                let id = $(this).data('id');

                if (!id) return;

                $.ajax({
                    url: "/transaksi/edit/" + id,
                    type: "GET",

                    success: function(response) {

                        if (response.status !== 200) return;

                        let data = response.data;
                        let cucian = data.cucian;

                        $('#modalTransaksiTitle').text('Edit Transaksi');

                        // reset dulu biar bersih
                        $('#transaksiForm')[0].reset();

                        $('#transaksiId').val(data.id);
                        $('#kode_transaksi').val(data.kode_transaksi);

                        // set pelanggan dulu
                        $('#pelanggan_id').val(cucian.id).trigger('change');

                        // tunggu AJAX cucian selesai (penting!)
                        setTimeout(function() {

                            $('#cucian_id').val(cucian.id);

                            $('#tanggal_masuk').val(cucian.tanggal_masuk);
                            $('#tanggal_keluar').val(cucian.tanggal_keluar ?? '-');

                            $('#paket_cucian').val(cucian.paket_cucian?.nama_paket ??
                                '-');
                            $('#pesanan_plus').val(cucian.pesanan_plus
                                ?.nama_pesanan_plus ?? '-');

                            $('#berat_pakaian').val(cucian.berat_pakaian + ' Kg');

                            $('#total_bayar').val(
                                parseFloat(data.total_bayar).toLocaleString('id-ID')
                            );

                            $('#total_bayar_hidden').val(data.total_bayar);

                            let html = '';

                            $.each(cucian.detail_cucian, function(i, item) {
                                html += `
                        <tr>
                            <td>${item.list_cucian?.nama_list ?? '-'}</td>
                            <td>${item.jumlah_pakaian}</td>
                        </tr>
                    `;
                            });

                            $('#detail_transaksi').html(html);

                        }, 300);

                        $('#TransaksiModal').modal('show');
                    }
                });
            });

            // ================= SIMPAN / UPDATE TRANSAKSI =================
            $('#transaksiForm').submit(function(e) {

                e.preventDefault();

                let id = $('#transaksiId').val();

                let url = id == '' ?
                    "{{ route('transaksi.simpan') }}" :
                    "/transaksi/update-transaksi/" + id;

                $.ajax({

                    url: url,

                    type: "POST",

                    data: {

                        _token: $('meta[name="csrf-token"]').attr('content'),

                        kode_transaksi: $('#kode_transaksi').val(),

                        cucian_id: $('#cucian_id').val(),

                        total_bayar: $('#total_bayar_hidden').val()

                    },

                    success: function(response) {

                        if (response.status == 200) {

                            $('#TransaksiModal').modal('hide');

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });

                            $('#transaksi').DataTable().ajax.reload(
                                null,
                                false
                            );

                        } else if (response.status == 400) {

                            let error = '';

                            $.each(response.errors, function(key, value) {

                                error += value + '<br>';

                            });

                            Swal.fire({
                                icon: 'error',
                                html: error
                            });

                        }

                    },

                    error: function(xhr) {

                        console.log(xhr.responseText);

                        Swal.fire(
                            'Error',
                            'Gagal menyimpan data',
                            'error'
                        );

                    }

                });

            });
        });
    </script>
@endsection
