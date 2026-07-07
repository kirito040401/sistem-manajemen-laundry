@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data List Pakaian</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ '/' }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data List Pakaian</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Simple Datatable start -->
    <div class="card-box mb-30">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">List Pakaian</h4>
            @canAccess('list-pakaian.simpan')
            <div class="mb-3 d-flex justify-content-between">
                <button class="btn btn-primary create-list-pakaian mr-10">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
            @endcanAccess
        </div>
        <div class="pb-20">
            <table class="table stripe hover nowrap" id="list-pakaian">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Kode Pakaian</th>
                        <th>Nama Pakaian</th>
                        <!-- <th>Penginput</th> -->
                        <th class="datatable-nosort">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('form.list-pakaian.input-all')
    @include('componets.footer')
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#list-pakaian').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('list-pakaian.get') }}",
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
                        data: 'nama_list',
                        name: 'nama_list'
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
            $(document).on('click', '.create-list-pakaian', function() {
                $('#modalList-cucian').text('Tambah Paket Cucian');
                document.getElementById('List-cucianForm').reset();
                $('#listcucianId').val('');
                $('#List-CucianModal').modal('show');
            });

            // ========== EDIT PELANGGAN ==========
            $(document).on('click', '.edit-list-pakaian', function() {
                let id = $(this).data('id');

                let url = "{{ route('list-pakaian.edit', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success: function(response) {

                        if (!response) {
                            Swal.fire(
                                'Error',
                                'Data List Pakaian tidak ditemukan',
                                'error'
                            );
                            return;
                        }

                        $('#modalList-cucian').text('Edit Data List Pakaian');
                        $('#listcucianId').val(response.id);
                        $('#kode_cucian').val(response.kode_cucian);
                        $('#nama_list').val(response.nama_list);

                        $('#List-CucianModal').modal('show');
                    },
                    error: function() {
                        Swal.fire(
                            'Error',
                            'Gagal mengambil data List Pakaian',
                            'error'
                        );
                    }
                });
            });


            // ========== SIMPAN / UPDATE PELANGGAN ==========
            $('#List-cucianForm').on('submit', function(e) {
                e.preventDefault();

                var id = $('#listcucianId').val();
                var url = id ? '/list-pakaian/update-list-pakaian/' + id : '/list-pakaian/simpan-list-pakaian';
                var formData = new FormData(this);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status === 200) {
                            $('#List-CucianModal').modal('hide');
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
                                    $('#list-pakaian').DataTable().ajax.reload(null,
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


            $(document).on('click', '.delete-list-pakaian', function() {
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
                            url: '/list-pakaian/delete-list-pakaian/' + id,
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
                                            $('#list-pakaian').DataTable().ajax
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
