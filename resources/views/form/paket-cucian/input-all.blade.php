    {{-- ====================== MODAL TAMBAH / EDIT Paket Cucian ====================== --}}
<div class="modal fade" id="Paket_cucianModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalPaket_cucian"></h5>

                <!-- ❌ Close hanya via silang -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="Paket_cucianForm" enctype="multipart/form-data">
                    @csrf

                    <ul class="alert alert-warning d-none" id="save_errorlist"></ul>
                    <input type="hidden" id="paketcucianId" name="id">

                    <div class="form-group">
                        <label for="nama_paket" class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="nama_paket" name="nama_paket" required
                            autofocus placeholder="Masukan Nama Paket">
                    </div>
                    <div class="form-group">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="text" class="form-control" id="harga" name="harga" required
                            autofocus placeholder="Masukan Harga Paket">
                    </div>
                    <div class="form-group">
                        <label for="deskripsi" class="form-label">deskripsi</label>
                        <textarea type="textarea" class="form-control" id="deskripsi" name="deskripsi" required
                            autofocus placeholder="Masukan Deskripsi"></textarea>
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
