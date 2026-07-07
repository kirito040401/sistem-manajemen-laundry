    {{-- ====================== MODAL TAMBAH / EDIT Paket Cucian ====================== --}}
<div class="modal fade" id="List-CucianModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalList-cucian"></h5>

                <!-- ❌ Close hanya via silang -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="List-cucianForm" enctype="multipart/form-data">
                    @csrf

                    <ul class="alert alert-warning d-none" id="save_errorlist"></ul>
                    <input type="hidden" id="listcucianId" name="id">

                    <div class="form-group">
                        <label for="kode_cucian" class="form-label">Kode Pakaian</label>
                        <input type="text" class="form-control" id="kode_cucian" name="kode_cucian" required
                            autofocus placeholder="Masukan Kode Cucian">
                    </div>
                    <div class="form-group">
                        <label for="nama_list" class="form-label">Nama Pakaian</label>
                        <input type="text" class="form-control" id="nama_list" name="nama_list" required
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
