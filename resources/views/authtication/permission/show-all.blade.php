@extends('index')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data Role</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ '/' }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Role</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Simple Datatable start -->
    <div class="card-box mb-30">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Role</h4>
            <div class="mb-3 d-flex justify-content-between">
                <button class="btn btn-primary create-role mr-10">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
        </div>
        <div class="pb-20">
            <table class="table stripe hover nowrap" id="dataRole">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>nama role</th>
                        <th>Permission</th>
                        <!-- <th>Penginput</th> -->
                        <th class="datatable-nosort">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('authtication.permission.input-all')
    @include('componets.footer')
    </div>
@endsection

@section('js')
    <script>
        $(function() {

            //=====================================================
            // CSRF
            //=====================================================
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            //=====================================================
            // DATATABLE
            //=====================================================
            let table = $('#dataRole').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('role.get') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_role',
                        name: 'nama_role'
                    },
                    {
                        data: 'permission',
                        name: 'permission'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            //=====================================================
            // TAMBAH
            //=====================================================
            //==========================
            // TAMBAH
            //==========================

            $(document).on('click', '.create-role', function() {

                $('#formRole')[0].reset();

                $('#id_role').val('');

                $('#judulModal').text('Tambah Role');

                $('input[name="permissions[]"]').prop('checked', false);

                $('#modalRole').modal('show');

            });

            //==========================
            // EDIT
            //==========================

            $(document).on('click', '.editRole', function() {

                let id = $(this).data('id');

                $.get("{{ url('role/edit') }}/" + id, function(res) {

                    $('#judulModal').text('Edit Role');

                    $('#id_role').val(res.role.id);

                    $('#nama_role').val(res.role.nama_role);

                    // $('#level').val(res.role.level);

                    $('input[name="permissions[]"]').prop('checked', false);

                    $.each(res.permissions, function(i, val) {

                        $('#permission_' + val).prop('checked', true);

                    });

                    $('#modalRole').modal('show');

                });

            });

            // Pilih semua pada card yang diklik
            $(document).on('click', '.check-group', function() {

                $(this)
                    .closest('.permission-card')
                    .find('.permission-checkbox')
                    .prop('checked', true);

            });

            // Batal semua pada card yang diklik
            $(document).on('click', '.uncheck-group', function() {

                $(this)
                    .closest('.permission-card')
                    .find('.permission-checkbox')
                    .prop('checked', false);

            });

            //==========================
            // SIMPAN / UPDATE
            //==========================

            $('#formRole').submit(function(e) {

                e.preventDefault();

                let id = $('#id_role').val();

                let url = '';

                if (id == '') {

                    url = "{{ route('role.simpan') }}";

                } else {

                    url = "{{ url('role/update-role') }}/" + id;

                }

                $.ajax({

                    url: url,

                    type: "POST",

                    data: $(this).serialize(),

                    beforeSend: function() {

                        $('#btnSave')
                            .html('<i class="fa fa-spinner fa-spin"></i> Loading...')
                            .prop('disabled', true);

                    },

                    success: function(res) {

                        $('#btnSave')
                            .html('Simpan')
                            .prop('disabled', false);

                        $('#modalRole').modal('hide');

                        $('#dataRole').DataTable().ajax.reload(null, false);

                        Swal.fire(
                            'Berhasil',
                            res.message,
                            'success'
                        );

                    },

                    error: function(xhr) {

                        $('#btnSave')
                            .html('Simpan')
                            .prop('disabled', false);

                        let pesan = '';

                        if (xhr.responseJSON.errors) {

                            $.each(xhr.responseJSON.errors, function(i, v) {

                                pesan += v[0] + '<br>';

                            });

                        } else {

                            pesan = xhr.responseJSON.message;

                        }

                        Swal.fire(
                            'Error',
                            pesan,
                            'error'
                        );

                    }

                });

            });

            //=====================================================
            // DELETE
            //=====================================================
            $(document).on('click', '.deleteRole', function() {

                let id = $(this).data('id');

                Swal.fire({

                    title: 'Hapus Data?',

                    text: 'Data akan dihapus.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonText: 'Ya'

                }).then((result) => {

                    if (result.isConfirmed) {

                        $.ajax({

                            url: "{{ url('role/delete-role') }}/" + id,

                            type: "DELETE",

                            success: function(res) {

                                Swal.fire(
                                    'Berhasil',
                                    res.message,
                                    'success'
                                );

                                table.ajax.reload(null, false);

                            },

                            error: function(xhr) {

                                Swal.fire(
                                    'Error',
                                    xhr.responseJSON.message,
                                    'error'
                                );

                            }

                        });

                    }

                });

            });

        });
    </script>
@endsection
