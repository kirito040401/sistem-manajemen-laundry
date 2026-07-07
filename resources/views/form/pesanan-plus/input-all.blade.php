    {{-- ====================== MODAL TAMBAH / EDIT Paket Cucian ====================== --}}
<div class="modal fade" id="PlusModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalPlus"></h5>

                <!-- ❌ Close hanya via silang -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="PlusForm" enctype="multipart/form-data">
                    @csrf

                    <ul class="alert alert-warning d-none" id="save_errorlist"></ul>
                    <input type="hidden" id="plusId" name="id">

                    <div class="form-group">
                        <label for="kode_pesanan_plus" class="form-label">Kode Tambahan Pesanan</label>
                        <input type="text" class="form-control" id="kode_pesanan_plus" name="kode_pesanan_plus" required
                            autofocus placeholder="Masukan Kode Cucian">
                    </div>
                    <div class="form-group">
                        <label for="nama_pesanan_plus" class="form-label">Nama Pesanan</label>
                        <input type="text" class="form-control" id="nama_pesanan_plus" name="nama_pesanan_plus" required
                            autofocus placeholder="Masukan Harga Paket">
                    </div>
                    <div class="form-group">
                        <label for="harga_pesanan_plus" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga_pesanan_plus" name="harga_pesanan_plus" required
                            autofocus placeholder="Masukan Harga Paket">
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
