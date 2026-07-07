{{-- ========================= MODAL TAMBAH / EDIT TRANSAKSI ========================= --}}
<div class="modal fade"
    id="TransaksiModal"
    tabindex="-1"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title" id="modalTransaksiTitle">
                    Tambah Transaksi
                </h5>

                <button type="button"
                    class="close text-white"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <form id="transaksiForm" action="javascript:void(0)" method="POST">

                @csrf

                <input type="hidden" id="transaksiId" name="id">
                <input type="hidden" id="cucian_id" name="cucian_id">
                <input type="hidden" id="total_bayar_hidden" name="total_bayar">

                <div class="modal-body">

                    <div class="row">

                        {{-- Kode Transaksi --}}
                        <div class="col-md-2">

                            <div class="form-group">

                                <label>Kode Transaksi</label>

                                <input type="text"
                                    class="form-control"
                                    id="kode_transaksi"
                                    name="kode_transaksi"
                                    readonly>

                            </div>

                        </div>

                        {{-- Pelanggan --}}
                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Pelanggan</label>

                                <select class="form-control"
                                    id="pelanggan_id">

                                    <option value="">
                                        Pilih Pelanggan
                                    </option>

                                    @foreach ($pelanggan as $item)

                                        <option value="{{ $item->id }}">
                                            {{ $item->kode_cucian }}
                                            -
                                            {{ $item->pelanggan->nama_pelanggan }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="form-group">

                                <label>Tanggal Masuk</label>

                                <input type="text"
                                    class="form-control"
                                    id="tanggal_masuk"
                                    readonly>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="form-group">

                                <label>Tanggal Keluar</label>

                                <input type="text"
                                    class="form-control"
                                    id="tanggal_keluar"
                                    readonly>

                            </div>

                        </div>

                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Paket</label>

                                <input type="text"
                                    class="form-control"
                                    id="paket_cucian"
                                    readonly>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Pesanan Tambahan</label>

                                <input type="text"
                                    class="form-control"
                                    id="pesanan_plus"
                                    readonly>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="form-group">

                                <label>Berat</label>

                                <input type="text"
                                    class="form-control"
                                    id="berat_pakaian"
                                    readonly>

                            </div>

                        </div>

                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Total Bayar</label>

                                <input type="text"
                                    class="form-control"
                                    id="total_bayar"
                                    readonly>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <h5>Detail Jenis Pakaian</h5>

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead>

                                <tr>

                                    <th>Jenis Pakaian</th>
                                    <th>Jumlah</th>

                                </tr>

                            </thead>

                            <tbody id="detail_transaksi"></tbody>

                        </table>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                        class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
