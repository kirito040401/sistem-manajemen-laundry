@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data Form Cucian</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ '/' }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Form Cucian</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Simple Datatable start -->
    <div class="card-box mb-30">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Daftar Cucian</h4>
            @canAccess('cucian.simpan')
            <div class="mb-3 d-flex justify-content-between">
                <button class="btn btn-primary create-cucian mr-10">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
            @endcanAccess
        </div>
        <div class="pb-20">
            <table class="table stripe hover nowrap" id="cucian">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Kode Cucian</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Masuk</th>
                        <th>Tanggal keluar</th>
                        <th>Status</th>
                        <!-- <th>Penginput</th> -->
                        <th class="datatable-nosort">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('form.cucian.input-all')
    @include('componets.footer')
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // let paket = @json($paket_cucian);
            let listCucian = @json($list_cucian);

            // let pesananPlus = @json($pesanan_plus);
            let indexPesananPlus = 0;

            $('#cucian').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('cucian.get') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'kode_cucian',
                        name: 'kode_cucian'
                    },
                    {
                        data: 'nama_pelanggan',
                        name: 'nama_pelanggan'
                    },
                    {
                        data: 'tanggal_masuk',
                        name: 'tanggal_masuk'
                    },
                    {
                        data: 'tanggal_keluar',
                        name: 'tanggal_keluar'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    // { data: 'penginput', name: 'penginput' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            // ========== TAMBAH PELANGGAN ==========
            $('.create-cucian').click(function() {

                $('#modalCucianTitle').text('Tambah Paket Cucian');

                $('#cucianForm')[0].reset();
                $('#cucianId').val('');

                // reset detail
                $('#detailTable tbody').empty();
                $('#detailTable tbody').append(createRow());

                // reset pesanan tambahan
                $('#pesananPlusTable tbody').empty();
                indexPesananPlus = 0;

                // reset total
                $('#grand_total').val(0);

                $.ajax({
                    url: "{{ route('cucian.generate') }}",
                    type: "GET",
                    dataType: "json",
                    success: function(res) {

                        $('#kode_cucian').val(res.kode);

                        hitungGrandTotal();

                        $('#CucianModal').modal('show');
                    },
                    error: function(xhr) {

                        console.log(xhr.responseText);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Gagal mengambil kode cucian'
                        });

                    }
                });

            });

            // ================= CREATE ROW =================
            function createRow() {

                let option = '';

                listCucian.forEach(function(item) {

                    option += `
                <option value="${item.id}">
                    ${item.kode_cucian} - ${item.nama_list}
                </option>
            `;

                });

                return `

            <tr>

                <td>

                    <select class="form-control"
                        name="list_cucian_id[]"
                        required>

                        <option value="">
                            Pilih Jenis Pakaian
                        </option>

                        ${option}

                    </select>

                </td>

                <td>

                    <input type="number"
                        class="form-control"
                        name="jumlah_pakaian[]"
                        value="1"
                        min="1"
                        required>

                </td>

                <td>

                    <button type="button"
                        class="btn btn-danger hapusBaris">

                        Hapus

                    </button>

                </td>

            </tr>

        `;

            }

            function createPesananPlusRow(index) {

                let option = '';

                @foreach ($pesanan_plus as $item)

                    option += `
            <option
                value="{{ $item->id }}"
                data-harga="{{ $item->harga_pesanan_plus }}">

                {{ $item->nama_pesanan_plus }}
                -
                Rp {{ number_format($item->harga_pesanan_plus, 0, ',', '.') }}

            </option>
        `;
                @endforeach

                return `

    <tr>

        <td>

            <select

                class="form-control pesanan-plus"

                name="cucian_pesanan_plus[${index}][pesanan_plus_id]">

                <option value="">
                    Pilih Pesanan
                </option>

                ${option}

            </select>

        </td>

        <td>

            <input
                type="text"
                class="form-control harga_plus"
                readonly
                value="0">

        </td>

        <td>

            <input

                type="number"

                class="form-control jumlah_plus"

                min="1"

                value="1"

                name="cucian_pesanan_plus[${index}][jumlah_pesanan_plus]">

        </td>

        <td>

            <input

                type="text"

                class="form-control subtotal_plus"

                readonly

                value="0">

        </td>

        <td>

            <button

                type="button"

                class="btn btn-danger hapusPesananPlus">

                Hapus

            </button>

        </td>

    </tr>

    `;

            }


            // ================= TAMBAH BARIS AWAL =================
            $('#detailTable tbody').append(createRow());


            // ================= TAMBAH ITEM =================
            $('#tambahBaris').click(function() {

                $('#detailTable tbody').append(createRow());

            });

            $('#tambahPesananPlus').click(function() {

                $('#pesananPlusTable tbody').append(

                    createPesananPlusRow(indexPesananPlus)

                );

                indexPesananPlus++;

            });


            // ================= HAPUS ITEM =================
            $(document).on('click', '.hapusBaris', function() {

                $(this).closest('tr').remove();

            });

            $(document).on('click', '.hapusPesananPlus', function() {

                $(this).closest('tr').remove();

                hitungGrandTotal();

            });

            $(document).on('change', '.pesanan-plus', function() {

                let row = $(this).closest('tr');

                let harga = parseFloat(

                    $(this).find(':selected').data('harga')

                ) || 0;

                row.find('.harga_plus').val(

                    harga.toLocaleString('id-ID')

                );

                hitungSubtotal(row);

            });

            $(document).on('keyup change', '.jumlah_plus', function() {

                hitungSubtotal(

                    $(this).closest('tr')

                );

            });

            function hitungSubtotal(row) {

                let harga = parseFloat(
                    row.find('.pesanan-plus option:selected').data('harga')
                ) || 0;

                let jumlah = parseFloat(
                    row.find('.jumlah_plus').val()
                ) || 0;

                let subtotal = harga * jumlah;

                row.find('.harga_plus').val(harga);

                row.find('.subtotal_plus').val(subtotal);

                hitungGrandTotal();

            }

            // ================= HITUNG GRAND TOTAL =================
            function hitungGrandTotal() {

                let hargaPaket = parseFloat(
                    $('#paket_id option:selected').data('harga')
                ) || 0;

                let berat = parseFloat(
                    $('#berat_pakaian').val()
                ) || 0;

                let totalPaket = hargaPaket * berat;

                let totalPlus = 0;

                $('#pesananPlusTable tbody tr').each(function() {

                    totalPlus += parseFloat(
                        $(this).find('.subtotal_plus').val()
                    ) || 0;

                });

                let grandTotal = totalPaket + totalPlus;

                $('#grand_total').val(
                    grandTotal.toLocaleString('id-ID')
                );

            }


            // ================= EVENT =================
            $('#paket_id,#berat_pakaian').on('change keyup', function() {

                hitungGrandTotal();

            });

            // ================= EDIT CUCIAN =================
            $(document).on('click', '.editCucian', function() {

                let id = $(this).data('id');

                $.ajax({

                    type: "GET",
                    url: "/cucian/edit/" + id,
                    dataType: "json",

                    success: function(response) {

                        if (response.status != 200) {

                            Swal.fire(
                                'Error',
                                'Data tidak ditemukan',
                                'error'
                            );

                            return;
                        }

                        let data = response.data;

                        // ================= JUDUL =================
                        $('#modalCucianTitle').text('Edit Cucian');

                        // ================= HEADER =================
                        $('#cucianId').val(data.id);
                        $('#kode_cucian').val(data.kode_cucian);

                        $('select[name="pelanggan_id"]')
                            .val(data.pelanggan_id);

                        $('#paket_id')
                            .val(data.paket_cucian_id)
                            .trigger('change');

                        $('#berat_pakaian')
                            .val(data.berat_pakaian);

                        $('input[name="tanggal_masuk"]')
                            .val(data.tanggal_masuk);

                        $('input[name="tanggal_keluar"]')
                            .val(data.tanggal_keluar);

                        // ================= RESET TABLE =================
                        $('#detailTable tbody').empty();

                        $('#pesananPlusTable tbody').empty();

                        indexPesananPlus = 0;

                        // ================= PESANAN TAMBAHAN =================
                        if (data.cucian_pesanan_plus &&
                            data.cucian_pesanan_plus.length > 0) {

                            $.each(data.cucian_pesanan_plus, function(index, item) {

                                $('#pesananPlusTable tbody').append(
                                    createPesananPlusRow(indexPesananPlus)
                                );

                                let row = $('#pesananPlusTable tbody tr:last');

                                row.find('.pesanan-plus')
                                    .val(item.pesanan_plus_id)
                                    .trigger('change');

                                row.find('.jumlah_plus')
                                    .val(item.jumlah_pesanan_plus);

                                row.find('.harga_plus')
                                    .val(item.harga_pesanan_plus);

                                row.find('.subtotal_plus')
                                    .val(item.total_harga_pesanan_plus);

                                hitungSubtotal(row);

                                indexPesananPlus++;

                            });

                        }

                        // ================= DETAIL PAKAIAN =================
                        $.each(data.detail_cucian, function(i, item) {

                            let listOption = `
                    <option value="">
                        Pilih Jenis Pakaian
                    </option>
                `;

                            listCucian.forEach(function(list) {

                                let selected = list.id == item.list_cucian_id ?
                                    'selected' :
                                    '';

                                listOption += `
                        <option value="${list.id}" ${selected}>
                            ${list.kode_cucian} - ${list.nama_list}
                        </option>
                    `;

                            });

                            let row = `
                    <tr>

                        <td>

                            <select
                                class="form-control"
                                name="list_cucian_id[]"
                                required>

                                ${listOption}

                            </select>

                        </td>

                        <td>

                            <input
                                type="number"
                                class="form-control"
                                name="jumlah_pakaian[]"
                                value="${item.jumlah_pakaian}"
                                min="1"
                                required>

                        </td>

                        <td>

                            <button
                                type="button"
                                class="btn btn-danger hapusBaris">

                                Hapus

                            </button>

                        </td>

                    </tr>
                `;

                            $('#detailTable tbody').append(row);

                        });

                        // ================= HITUNG ULANG =================
                        hitungGrandTotal();

                        // ================= TAMPILKAN MODAL =================
                        $('#CucianModal').modal('show');

                    },

                    error: function(xhr) {

                        console.log(xhr.responseText);

                        Swal.fire({

                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message ?? 'Gagal mengambil data'

                        });

                    }

                });

            });

            $(document).on('click', '.bayarCucian', function() {

                let id = $(this).data('id');

                $.ajax({
                    type: "GET",
                    url: "/cucian/edit/" + id,
                    dataType: "json",

                    success: function(response) {

                        if (response.status != 200) {
                            Swal.fire('Error', 'Data tidak ditemukan', 'error');
                            return;
                        }

                        let data = response.data;

                        $('#bayar_cucian_id').val(data.id);

                        $('#kode_transaksi').val('TRX' + Date.now());

                        $('#nama_pelanggan').val(
                            (data.pelanggan?.kode_pelanggan ?? '') +
                            ' - ' +
                            (data.pelanggan?.nama_pelanggan ?? '-')
                        );

                        $('#tanggal_masuk').val(data.tanggal_masuk);

                        $('#tanggal_keluar').val(
                            data.tanggal_keluar ?? '-'
                        );

                        $('#paket').val(
                            data.paket_cucian?.nama_paket ?? '-'
                        );

                        let pesananHtml = '';

                        if (data.cucian_pesanan_plus &&
                            data.cucian_pesanan_plus.length > 0) {

                            $.each(data.cucian_pesanan_plus, function(i, item) {

                                pesananHtml += `
            <tr>

                <td>${i+1}</td>

                <td>${item.pesanan_plus.nama_pesanan_plus}</td>

                <td class="text-center">
                    ${item.jumlah_pesanan_plus}
                </td>

                <td class="text-right">
                    Rp ${parseInt(item.harga_pesanan_plus)
                        .toLocaleString('id-ID')}
                </td>

                <td class="text-right">
                    Rp ${parseInt(item.total_harga_pesanan_plus)
                        .toLocaleString('id-ID')}
                </td>

            </tr>
        `;

                            });

                        } else {

                            pesananHtml = `
        <tr>

            <td colspan="5"
                class="text-center">

                Tidak ada pesanan tambahan

            </td>

        </tr>
    `;

                        }

                        $('#pesananPlusBayar').html(pesananHtml);

                        $('#bayar_berat_pakaian').val(
                            data.berat_pakaian + ' Kg'
                        );

                        $('#bayar_total').val(data.total_harga);

                        $('#total_bayar_view').val(
                            'Rp ' + parseInt(data.total_harga).toLocaleString('id-ID')
                        );

                        let detail = '';

                        $.each(data.detail_cucian, function(i, item) {

                            detail += `
                    <tr>
                        <td>${item.list_cucian.nama_list}</td>
                        <td>${item.jumlah_pakaian}</td>
                    </tr>
                `;

                        });

                        $('#detailBayar').html(detail);

                        $('#BayarModal').modal('show');
                    }
                });

            });

            $('#bayarForm').submit(function(e) {

                e.preventDefault();

                let metode = $('select[name="status_transaksi"]').val();

                let url = '';

                if (metode == 'tunai') {

                    url = '/cucian/bayar-tunai';

                } else if (metode == 'non_tunai') {

                    Swal.fire({
                        icon: 'info',
                        title: 'Fitur Belum Tersedia',
                        text: 'Pembayaran non tunai belum diaktifkan. Silakan gunakan pembayaran tunai.',
                        confirmButtonText: 'OK'
                    });

                    return;
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: $(this).serialize(),

                    success: function(res) {

                        $('#BayarModal').modal('hide');

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message
                        });

                        $('#cucian').DataTable().ajax.reload(null, false);

                    },

                    error: function() {

                        Swal.fire(
                            'Error',
                            'Gagal melakukan pembayaran',
                            'error'
                        );

                    }
                });

            });

            // ========== SIMPAN / UPDATE PELANGGAN ==========
            $('#cucianForm').on('submit', function(e) {
                e.preventDefault();

                var id = $('#cucianId').val();
                var url = id ? '/cucian/update-cucian/' + id :
                    '/cucian/simpan-cucian';
                var formData = new FormData(this);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status === 200) {
                            $('#CucianModal').modal('hide');
                            swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1000
                            }).then(() => {
                                // Menampilkan animasi loading sebelum DataTable di-reload
                                Swal.fire({
                                    title: 'Refreshing Data',
                                    text: 'Data sedang di proses...',
                                    icon: 'info',
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal
                                            .showLoading(); // Menampilkan animasi loading
                                    }
                                });

                                // Reload DataTable setelah SweetAlert animasi ditampilkan
                                setTimeout(() => {
                                    $('#cucian').DataTable().ajax.reload(
                                        null,
                                        false
                                    ); // Reload table tanpa reset halaman
                                    Swal
                                        .close(); // Menutup SweetAlert setelah data di-refresh
                                }, 2000); // Waktu animasi sebelum tabel di-reload
                            });
                        } else if (response.status === 400) {
                            let errors = response.errors;
                            let errorMessages = '';
                            $.each(errors, function(key, value) {
                                errorMessages += value + '<br>';
                            });
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'error',
                                title: 'Error!',
                                html: errorMessages,
                                showConfirmButton: false,
                                timer: 1000
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error saving data:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Gagal menyimpan data.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });


            $(document).on('click', '.deleteCucian', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Anda tidak akan dapat mengembalikan data ini!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/cucian/delete-cucian/' + id,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    // Menampilkan animasi loading sebelum DataTable di-refresh
                                    Swal.fire({
                                        title: 'Refreshing Data',
                                        text: 'Data sedang di proses...',
                                        icon: 'info',
                                        timerProgressBar: true,
                                        showConfirmButton: false,
                                        allowOutsideClick: false,
                                        didOpen: () => {
                                            Swal
                                                .showLoading(); // Menampilkan animasi loading
                                        }
                                    });

                                    // Refresh DataTable setelah SweetAlert animasi ditampilkan
                                    setTimeout(() => {
                                            $('#cucian').DataTable()
                                                .ajax
                                                .reload(null,
                                                    false
                                                ); // Reload hanya DataTable tanpa reload halaman
                                            Swal
                                                .close(); // Menutup SweetAlert setelah data di-refresh
                                        },
                                        2000
                                    ); // Waktu animasi sebelum tabel di-refresh
                                });
                            },
                            error: function(xhr, status, error) {
                                console.error('Error deleting data:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'Gagal menghapus data.',
                                });
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection
