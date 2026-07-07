@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data Cabang Landry</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ '/' }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Cabang Landry</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Simple Datatable start -->
    <div class="card-box mb-30">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Cabang landry</h4>
            @canAccess('cabang.simpan')
            <div class="mb-3 d-flex justify-content-between">
                <button class="btn btn-primary create-cabang-landry mr-10">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
            @endcanAccess
        </div>
        <div class="pb-20">
            <table class="table stripe hover nowrap" id="cabang">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Photo</th>
                        <th>Kode Cabang</th>
                        <th>Nama Cabang</th>
                        <th>No. Telp</th>
                        <th>Alamat</th>
                        <!-- <th>Penginput</th> -->
                        <th class="datatable-nosort">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('form.cabang.input-all')
    @include('componets.footer')
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#cabang').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('cabang.get') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'photo_cabang',
                        name: 'photo_cabang'
                    },
                    {
                        data: 'kode_cabang',
                        name: 'kode_cabang'
                    },
                    {
                        data: 'nama_cabang',
                        name: 'nama_cabang'
                    },
                    {
                        data: 'telp_cabang',
                        name: 'telp_cabang'
                    },
                    {
                        data: 'alamat_cabang',
                        name: 'alamat_cabang'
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
            $(document).on('click', '.create-cabang-landry', function() {
                $('#modalCabang').text('Tambah Cabang');
                document.getElementById('CabangLandryForm').reset();
                $('#cabangId').val('');
                $('#CabangLandryModal').modal('show');
            });

            // ========== EDIT PELANGGAN ==========
            $(document).on('click', '.edit-cabang', function() {
                let id = $(this).data('id');

                let url = "{{ route('cabang.edit', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success: function(response) {

                        if (!response) {
                            Swal.fire(
                                'Error',
                                'Data cabang tidak ditemukan',
                                'error'
                            );
                            return;
                        }

                        $('#modalCabang').text('Edit Data Cabang');

                        $('#cabangId').val(response.id);
                        $('#kode_cabang').val(response.kode_cabang);
                        $('#nama_cabang').val(response.nama_cabang);
                        $('#alamat_cabang').val(response.alamat_cabang);
                        $('#telp_cabang').val(response.telp_cabang);

                        // kosongkan file input
                        $('#photo_cabang').val('');

                        // tampilkan foto lama
                        $('#preview_photo').attr('src', response.photo_url);

                        $('#CabangLandryModal').modal('show');
                    },
                    error: function() {
                        Swal.fire(
                            'Error',
                            'Gagal mengambil data Cabang',
                            'error'
                        );
                    }
                });
            });


            // ========== SIMPAN / UPDATE PELANGGAN ==========
            $('#CabangLandryForm').on('submit', function(e) {
                e.preventDefault();

                var id = $('#cabangId').val();
                var url = id ? '/cabang/update-cabang/' + id : '/cabang/simpan-cabang';
                var formData = new FormData(this);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status === 200) {
                            $('#CabangLandryModal').modal('hide');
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
                                    $('#cabang').DataTable().ajax.reload(null,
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


            $(document).on('click', '.delete-cabang', function() {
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
                            url: '/cabang/delete-cabang/' + id,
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
                                            $('#cabang').DataTable().ajax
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
