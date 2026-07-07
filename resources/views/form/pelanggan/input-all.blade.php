{{-- ====================== MODAL TAMBAH / EDIT Pelanggan ====================== --}}
<div class="modal fade" id="PelangganModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalPelanggan"></h5>

                <!-- ❌ Close hanya via silang -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="PelangganForm" enctype="multipart/form-data">
                    @csrf

                    <ul class="alert alert-warning d-none" id="save_errorlist"></ul>
                    <input type="hidden" id="pelangganId" name="id">

                    <div class="form-group">
                        <label>Kode Pelanggan</label>
                        <input type="text" class="form-control" id="kode_pelanggan" name="kode_pelanggan" readonly>
                    </div>

                    <div class="form-group">
                        <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required
                            autofocus placeholder="Masukan Nama Pelanggan">
                    </div>
                    <div class="form-group">
                        <label for="no_telp" class="form-label">No HP/Wa</label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" required autofocus
                            placeholder="Masukan No HP/Wa">
                    </div>
                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" required autofocus
                            placeholder="Masukan Alamat">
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
