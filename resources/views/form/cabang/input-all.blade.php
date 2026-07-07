    {{-- ====================== MODAL TAMBAH / EDIT Cabang ====================== --}}
    <div class="modal fade" id="CabangLandryModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true"
        data-backdrop="static" data-keyboard="false">

        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalCabang"></h5>

                    <!-- ❌ Close hanya via silang -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <form id="CabangLandryForm" enctype="multipart/form-data">
                        @csrf

                        <ul class="alert alert-warning d-none" id="save_errorlist"></ul>
                        <input type="hidden" id="cabangId" name="id">

                        <div class="form-group">
                            <label for="kode_cabang" class="form-label">Kode Cabang</label>
                            <input type="text" class="form-control" id="kode_cabang" name="kode_cabang" required
                                autofocus placeholder="Masukan Kode Cabang">
                        </div>
                        <div class="form-group">
                            <label for="nama_cabang" class="form-label">Nama Cabang</label>
                            <input type="text" class="form-control" id="nama_cabang" name="nama_cabang" required
                                autofocus placeholder="Masukan Nama Cabang">
                        </div>
                        <div class="form-group">
                            <label for="telp_cabang" class="form-label">No. Telp Cabang</label>
                            <input type="text" class="form-control" id="telp_cabang" name="telp_cabang" required
                                autofocus placeholder="Masukan Nama Cabang">
                        </div>
                        <div class="form-group">
                            <label for="photo_cabang" class="form-label">Photo Cabang</label>
                            <input type="file" class="form-control" id="photo_cabang" name="photo_cabang" required
                                autofocus placeholder="Masukan Photo Cabang">
                        </div>
                        <div class="form-group">
                            <label for="alamat_cabang" class="form-label">Alamat Cabang</label>
                            <textarea type="textarea" class="form-control" id="alamat_cabang" name="alamat_cabang" required autofocus
                                placeholder="Masukan Deskripsi"></textarea>
                        </div>


                        <div class="modal-footer mt-4">
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
