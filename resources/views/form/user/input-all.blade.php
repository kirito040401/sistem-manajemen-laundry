{{-- ====================== MODAL TAMBAH / EDIT PEGAWAI ====================== --}}
<div class="modal fade" id="PegawaiModal" tabindex="-1" aria-labelledby="modalPegawai" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header">
                <h5 class="modal-title" id="modalPegawai">Tambah Pegawai</h5>

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            {{-- Body --}}
            <div class="modal-body">

                <form id="PegawaiForm" enctype="multipart/form-data">
                    @csrf

                    <ul class="alert alert-warning d-none" id="save_errorlist"></ul>

                    <input type="hidden" name="id" id="pegawaiId">

                    <div class="row">

                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">

                            {{-- Username --}}
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    placeholder="Masukkan Username" required>
                            </div>

                            {{-- Nama --}}
                            <div class="form-group">
                                <label>Nama Pegawai</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Masukkan Nama Pegawai" required>
                            </div>

                            {{-- Email --}}
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Masukkan Email" required>
                            </div>

                            {{-- Password --}}
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Masukkan Password">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengubah password.
                                </small>
                            </div>

                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">

                            {{-- Level --}}
                            <div class="form-group">
                                <label>Tipe User</label>
                                <select class="form-control" id="level" name="level" required>

                                    <option value="">-- Pilih --</option>
                                    <option value="2">Admin</option>
                                    <option value="1">Pegawai</option>

                                </select>
                            </div>

                            {{-- Cabang Laundry --}}
                            <div class="form-group">
                                <label>Cabang Laundry</label>

                                <select class="form-control" id="cabanglandry_id" name="cabanglandry_id" required>

                                    <option value="">-- Pilih Cabang --</option>

                                    @foreach ($cabangLaundry as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->nama_cabang }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- role user --}}
                            <div class="form-group">
                                <label>Role User</label>
                                <select class="form-control" id="role_id" name="role_id" required>
                                    <option value="">-- Pilih Role --</option>
                                    @foreach ($roleUser as $role)
                                        <option value="{{ $role->id }}">
                                            {{ $role->nama_role }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Foto --}}
                            <div class="form-group">
                                <label>Foto Pegawai</label>

                                <input type="file" class="form-control" id="photo_user" name="photo_user"
                                    accept="image/*">

                                <div class="mt-3 text-center">
                                    <img id="previewPhoto" src="" class="img-thumbnail d-none" width="140">
                                </div>
                            </div>

                        </div>

                    </div>

                    <hr>

                    {{-- Footer --}}
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary" id="btnSavePegawai">
                            <i class="icon-copy dw dw-diskette1"></i>
                            Simpan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
