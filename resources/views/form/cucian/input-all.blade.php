{{-- ========================= MODAL TAMBAH / EDIT CUCIAN ========================= --}}
<style>
    #CucianModal .modal-dialog {
        max-width: 80vw;
        width: 80vw;
        margin: 10px auto;
    }

    #CucianModal .modal-body {
        padding: 20px;
    }

    #detailTable select,
    #detailTable input,
    #pesananPlusTable select,
    #pesananPlusTable input {
        width: 100%;
        min-width: 100%;
    }

    #detailTable td,
    #pesananPlusTable td {
        vertical-align: middle;
    }

    #detailTable,
    #pesananPlusTable {
        table-layout: auto;
        width: 100%;
    }
</style>
<div class="modal fade" id="CucianModal" tabindex="-1" aria-labelledby="modalCucianTitle" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title" id="modalCucianTitle">
                    Tambah Cucian
                </h5>

                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>

            <form id="cucianForm">
                @csrf

                <input type="hidden" id="cucianId" name="id">

                <div class="modal-body">

                    <div class="row">

                        {{-- Kode Cucian --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Kode Cucian</label>
                                <input type="text" class="form-control" id="kode_cucian" name="kode_cucian" readonly
                                    placeholder="Otomatis dibuat sistem">
                            </div>
                        </div>

                        {{-- Pelanggan --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Pelanggan</label>

                                <select class="form-control" name="pelanggan_id" required>

                                    <option value="">
                                        Pilih Pelanggan
                                    </option>

                                    @foreach ($pelanggan as $id => $nama)
                                        <option value="{{ $id }}">
                                            {{ $nama }}
                                        </option>
                                    @endforeach

                                </select>

                            </div>
                        </div>

                        {{-- Paket Cucian --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Paket Cucian</label>

                                <select class="form-control" id="paket_id" name="paket_cucian_id" required>

                                    <option value="">
                                        Pilih Paket
                                    </option>

                                    @foreach ($paket_cucian as $item)
                                        <option value="{{ $item->id }}" data-harga="{{ $item->harga }}">

                                            {{ $item->nama_paket }}
                                            -
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>
                        </div>

                        {{-- Berat --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Berat Cucian (Kg)</label>

                                <input type="number" class="form-control" id="berat_pakaian" name="berat_pakaian"
                                    value="1" min="1" required>

                            </div>
                        </div>

                        {{-- Tanggal Masuk --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Masuk</label>

                                <input type="date" class="form-control" name="tanggal_masuk"
                                    value="{{ date('Y-m-d') }}" required>

                            </div>
                        </div>

                        {{-- Tanggal Keluar --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Keluar</label>

                                <input type="date" class="form-control" name="tanggal_keluar" readonly>

                            </div>
                        </div>

                        {{-- Grand Total --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Grand Total</label>

                                <input type="text" class="form-control" id="grand_total" value="0" readonly>

                            </div>
                        </div>

                    </div>

                    <hr>

                    <div class="row">

                        {{-- ==================== JENIS PAKAIAN ==================== --}}
                        <div class="col-lg-5 pr-lg-2 mb-3">

                            <div class="card">

                                <div class="card-header bg-light d-flex justify-content-between align-items-center">

                                    <strong>
                                        Jenis Pakaian
                                    </strong>

                                    <button type="button" class="btn btn-success btn-sm" id="tambahBaris">

                                        <i class="fa fa-plus"></i>
                                        Tambah Item

                                    </button>

                                </div>

                                <div class="card-body p-2">

                                    <div class="table-responsive">

                                        <table class="table table-bordered mb-0" id="detailTable">

                                            <thead class="thead-light">

                                                <tr>

                                                    <th style="min-width:250px">Jenis Pakaian</th>
                                                    <th style="min-width:90px">Jumlah</th>
                                                    <th style="min-width:100px">Aksi</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- ==================== PESANAN TAMBAHAN ==================== --}}
                        <div class="col-lg-7 pl-lg-2 mb-3">

                            <div class="card">

                                <div class="card-header bg-light d-flex justify-content-between align-items-center">

                                    <strong>
                                        Pesanan Tambahan
                                    </strong>

                                    <button type="button" class="btn btn-success btn-sm" id="tambahPesananPlus">

                                        <i class="fa fa-plus"></i>
                                        Tambah Pesanan

                                    </button>

                                </div>

                                <div class="card-body p-2">

                                    <div class="table-responsive">

                                        <table class="table table-bordered mb-0" id="pesananPlusTable">

                                            <thead>

                                                <tr>

                                                    <th style="min-width:220px">Pesanan</th>
                                                    <th style="min-width:120px">Harga</th>
                                                    <th style="min-width:100px">Jumlah</th>
                                                    <th style="min-width:140px">Sub Total</th>
                                                    <th style="min-width:110px">Aksi</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- ========================= MODAL BAYAR ========================= --}}
<div class="modal fade" id="BayarModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h4>Pembayaran Cucian</h4>
                <button class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form id="bayarForm">
                @csrf

                <input type="hidden" id="bayar_cucian_id" name="cucian_id">
                <input type="hidden" id="bayar_total" name="total_bayar">

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-2">
                            <label>Kode Transaksi</label>
                            <input type="text" class="form-control" id="kode_transaksi" readonly>
                        </div>

                        <div class="col-md-3">
                            <label>Pelanggan</label>
                            <input type="text" class="form-control" id="nama_pelanggan" readonly>
                        </div>

                        <div class="col-md-2">
                            <label>Tanggal Masuk</label>
                            <input type="text" class="form-control" id="tanggal_masuk" readonly>
                        </div>

                        <div class="col-md-2">
                            <label>Tanggal Keluar</label>
                            <input type="text" class="form-control" id="tanggal_keluar" readonly>
                        </div>

                        <div class="col-md-3">
                            <label>Paket</label>
                            <input type="text" class="form-control" id="paket" readonly>
                        </div>

                    </div>

                    <hr>

                    <div class="row mb-3">

                        <div class="col-md-2">
                            <label>Berat</label>
                            <input type="text" class="form-control" id="bayar_berat_pakaian" readonly>
                        </div>

                        <div class="col-md-3">
                            <label>Total Bayar</label>
                            <input type="text" class="form-control" id="total_bayar_view" readonly>
                        </div>

                        <div class="col-md-3">
                            <label>Metode Pembayaran</label>

                            <select class="form-control" name="status_transaksi">

                                <option value="tunai">
                                    Tunai
                                </option>

                                <option value="non_tunai">
                                    Non Tunai
                                </option>

                            </select>

                        </div>

                    </div>

                    <hr>

                    <div class="row">

                        <!-- DETAIL PAKAIAN -->

                        <div class="col-md-7">

                            <h4>Detail Jenis Pakaian</h4>
                            <hr>

                            <table class="table table-bordered">

                                <thead class="thead-light">

                                    <tr>

                                        <th style="min-width:250px">Jenis Pakaian</th>

                                        <th style="min-width:90px">Jumlah</th>

                                    </tr>

                                </thead>

                                <tbody id="detailBayar"></tbody>

                            </table>

                        </div>

                        <!-- PESANAN TAMBAHAN -->

                        <div class="col-md-5">

                            <h4>Pesanan Tambahan</h4>
                            <hr>

                            <table class="table table-bordered">

                                <thead class="thead-light">

                                    <tr>

                                        <th>No</th>

                                        <th>Pesanan</th>

                                        <th>Qty</th>

                                        <th>Harga</th>

                                        <th>Subtotal</th>

                                    </tr>

                                </thead>

                                <tbody id="pesananPlusBayar">

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">
                        Bayar
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
