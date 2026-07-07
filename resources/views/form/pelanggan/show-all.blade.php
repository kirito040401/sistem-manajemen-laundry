@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data Pelanggan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ '/' }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data pelanggan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Simple Datatable start -->
    <div class="card-box mb-30">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Pelanggan</h4>
            @canAccess('pelanggan.simpan')
            <div class="mb-3 d-flex justify-content-between">
                <button class="btn btn-primary create-pelanggan mr-10">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
            @endcanAccess
        </div>
        <div class="pb-20">
            <table class="table stripe hover nowrap" id="pelanggan">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Kode Pelanggan</th>
                        <th>Nama Pelanggan</th>
                        <th>No HP/Wa</th>
                        <th>Alamat</th>
                        <!-- <th>Penginput</th> -->
                        <th class="datatable-nosort">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('form.pelanggan.input-all')
    @include('componets.footer')
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#pelanggan').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('pelanggan.get') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'kode_pelanggan',
                        name: 'kode_pelanggan'
                    },
                    {
                        data: 'nama_pelanggan',
                        name: 'nama_pelanggan'
                    },
                    {
                        data: 'no_telp',
                        name: 'no_telp'
                    },
                    {
                        data: 'alamat',
                        name: 'alamat'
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

            // ===================== TAMBAH DATA =====================
            $(document).on('click', '.create-pelanggan', function(e) {

                e.preventDefault();

                $('#PelangganForm')[0].reset();

                $('#pelangganId').val('');

                $('#modalPelanggan').html('Tambah Data Pelanggan');

                $('#PelangganModal').modal('show');

                $.ajax({
                    url: "{{ route('pelanggan.generate') }}",
                    type: "GET",
                    dataType: "json",

                    success: function(res) {

                        console.log(res);

                        $('#kode_pelanggan').val(res.kode);

                    },

                    error: function(xhr) {

                        console.log(xhr.responseText);

                    }

                });

            });

            // ========== EDIT PELANGGAN ==========
            $(document).on('click', '.editPelanggan', function() {
                let id = $(this).data('id');

                let url = "{{ route('pelanggan.edit', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success: function(response) {

                        if (!response) {
                            Swal.fire(
                                'Error',
                                'Data pelanggan tidak ditemukan',
                                'error'
                            );
                            return;
                        }

                        $('#modalPelanggan').text('Edit Data Pelanggan');
                        $('#pelangganId').val(response.id);
                        $('#kode_pelanggan').val(response.kode_pelanggan);
                        $('#nama_pelanggan').val(response.nama_pelanggan);
                        $('#no_telp').val(response.no_telp);
                        $('#alamat').val(response.alamat);

                        $('#PelangganModal').modal('show');
                    },
                    error: function() {
                        Swal.fire(
                            'Error',
                            'Gagal mengambil data pelanggan',
                            'error'
                        );
                    }
                });
            });


            // ========== SIMPAN / UPDATE PELANGGAN ==========
            $('#PelangganForm').on('submit', function(e) {
                e.preventDefault();

                var id = $('#pelangganId').val();
                var url = id ? '/pelanggan/update-pelanggan/' + id : '/pelanggan/simpan-pelanggan';
                var formData = new FormData(this);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status === 200) {
                            $('#PelangganModal').modal('hide');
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
                                    $('#pelanggan').DataTable().ajax.reload(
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


            $(document).on('click', '.delete-pelanggan', function() {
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
                            url: '/pelanggan/delete-pelanggan/' + id,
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
                                            $('#pelanggan').DataTable().ajax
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
