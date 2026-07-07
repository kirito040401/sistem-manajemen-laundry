@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data Paket Cucian</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ '/' }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data paket cucian</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Simple Datatable start -->
    <div class="card-box mb-30">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Paket Cucian</h4>
            @canAccess('paket-cucian.simpan')
            <div class="mb-3 d-flex justify-content-between">
                <button class="btn btn-primary create-paket-cucian mr-10">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
            @endcanAccess
        </div>
        <div class="pb-20">
            <table class="table stripe hover nowrap" id="paket-cucian">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Nama Paket</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <!-- <th>Penginput</th> -->
                        <th class="datatable-nosort">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('form.paket-cucian.input-all')
    @include('componets.footer')
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#paket-cucian').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('paket-cucian.get') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_paket',
                        name: 'nama_paket'
                    },
                    {
                        data: 'harga',
                        name: 'harga'
                    },
                    {
                        data: 'deskripsi',
                        name: 'deskripsi'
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
            $(document).on('click', '.create-paket-cucian', function() {
                $('#modalPaket_cucian').text('Tambah Paket Cucian');
                document.getElementById('Paket_cucianForm').reset();
                $('#paketcucianId').val('');
                $('#Paket_cucianModal').modal('show');
            });

            // ========== EDIT PELANGGAN ==========
            $(document).on('click', '.editPaketCucian', function() {
                let id = $(this).data('id');

                let url = "{{ route('paket-cucian.edit', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success: function(response) {

                        if (!response) {
                            Swal.fire(
                                'Error',
                                'Data Paket Cucian tidak ditemukan',
                                'error'
                            );
                            return;
                        }

                        $('#modalPaket_cucian').text('Edit Data Paket Cucian');
                        $('#paketcucianId').val(response.id);
                        $('#nama_paket').val(response.nama_paket);
                        $('#harga').val(response.harga);
                        $('#deskripsi').val(response.deskripsi);

                        $('#Paket_cucianModal').modal('show');
                    },
                    error: function() {
                        Swal.fire(
                            'Error',
                            'Gagal mengambil data paket cucian',
                            'error'
                        );
                    }
                });
            });


            // ========== SIMPAN / UPDATE PELANGGAN ==========
            $('#Paket_cucianForm').on('submit', function(e) {
                e.preventDefault();

                var id = $('#paketcucianId').val();
                var url = id ? '/paket-cucian/update-paket-cucian/' + id : '/paket-cucian/simpan-paket-cucian';
                var formData = new FormData(this);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status === 200) {
                            $('#Paket_cucianModal').modal('hide');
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
                                    $('#paket-cucian').DataTable().ajax.reload(null,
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


            $(document).on('click', '.deletePaketCucian', function() {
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
                            url: '/paket-cucian/delete-paket-cucian/' + id,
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
                                            $('#paket-cucian').DataTable().ajax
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
