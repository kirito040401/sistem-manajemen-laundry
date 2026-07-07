<style>
    .permission-card{
    border-radius:12px;
    overflow:hidden;
    transition:.25s;
}

.permission-card:hover{
    box-shadow:0 .5rem 1rem rgba(0,0,0,.12)!important;
}

.permission-card .card-header{
    font-size:15px;
    font-weight:600;
}

.permission-card .btn{
    transition:.25s;
    font-weight:600;
    letter-spacing:.3px;
}

.permission-card .btn i{
    font-size:14px;
}

.permission-card .btn:hover{
    transform:translateY(-2px);
}

.permission-card .badge{
    font-size:11px;
    padding:6px 10px;
}
</style>
<div class="modal fade" id="modalRole" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">

            <form id="formRole">

                @csrf

                <input type="hidden" id="id_role" name="id_role">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="judulModal">
                        Tambah Role
                    </h5>

                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Nama Role</label>

                                <input type="text" id="nama_role" name="nama_role" class="form-control">

                            </div>

                        </div>

                        {{-- <div class="col-md-6">

                            <div class="form-group">

                                <label>Level</label>

                                <select class="form-control"
                                        id="level"
                                        name="level">

                                    <option value="">Pilih Level</option>
                                    <option value="0">Super Admin</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Pegawai</option>

                                </select>

                            </div>

                        </div> --}}

                    </div>

                    <hr>

                    <h5 class="mb-3">
                        Permission
                    </h5>


                    <div class="row">

                        @foreach ($permissions as $group => $items)
                            <div class="col-md-6 mb-3">

                                <div class="card permission-card shadow-sm border-0">

                                    <div
                                        class="card-header bg-info text-white d-flex justify-content-between align-items-center">

                                        <strong>{{ strtoupper(str_replace('-', ' ', $group)) }}</strong>

                                        <span class="badge badge-light">
                                            {{ count($items) }} Permission
                                        </span>

                                    </div>

                                    <div class="card-body">

                                        {{-- Action Button --}}
                                        <div
                                            class="d-flex justify-content-end align-items-center mb-3 pb-2 border-bottom">

                                            <button type="button"
                                                class="btn btn-outline-success btn-sm rounded-pill px-3 mr-2 check-group">

                                                <i class="fa fa-check-circle mr-1"></i>
                                                Pilih Semua

                                            </button>

                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm rounded-pill px-3 uncheck-group">

                                                <i class="fa fa-times-circle mr-1"></i>
                                                Batal Semua

                                            </button>

                                        </div>

                                        <div class="row">

                                            @foreach ($items as $permission)
                                                @php
                                                    $action = last(explode('.', $permission->nama_permission));
                                                @endphp

                                                <div class="col-md-6 mb-2">

                                                    <div class="custom-control custom-checkbox">

                                                        <input type="checkbox"
                                                            class="custom-control-input permission-checkbox"
                                                            id="permission_{{ $permission->id }}" name="permissions[]"
                                                            value="{{ $permission->id }}">

                                                        <label class="custom-control-label"
                                                            for="permission_{{ $permission->id }}">

                                                            {{ strtoupper($action) }}

                                                        </label>

                                                    </div>

                                                </div>
                                            @endforeach

                                        </div>

                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">

                        Tutup

                    </button>

                    <button type="submit" id="btnSave" class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
