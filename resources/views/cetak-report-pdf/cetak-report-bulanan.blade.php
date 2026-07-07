<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Bulanan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #000;
        }

        h2,
        h3,
        p {
            margin: 0;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .header {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead th {
            border: 1px solid #000;
            background: #efefef;
            padding: 6px;
            text-align: center;
        }

        table tbody td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }

        table tfoot td {
            border: 1px solid #000;
            padding: 6px;
            font-weight: bold;
        }

        table.info {
            width: 100%;
            border: none;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table.info td {
            border: none !important;
            padding: 2px 0;
        }

        ul {
            margin: 0;
            padding-left: 15px;
        }

        .footer {
            margin-top: 50px;
        }

        .ttd {
            width: 250px;
            float: right;
            text-align: center;
        }
    </style>

</head>

<body>

    <div class="header text-center">

        <h2>{{ config('app.name') }}</h2>

        <h3>LAPORAN TRANSAKSI BULANAN</h3>

    </div>

    <br>

    <table class="info" width="100%">

        <tr>

            <td width="55%" valign="top">

                <table width="100%">

                    <tr>
                        <td width="28%">Periode</td>
                        <td width="3%">:</td>
                        <td>
                            {{ \Carbon\Carbon::createFromDate((int) $tahun, (int) $bulan, 1)->translatedFormat('F Y') }}
                        </td>
                    </tr>

                    <tr>
                        <td>Cabang Laundry</td>
                        <td>:</td>
                        <td>{{ $nama_cabang }}</td>
                    </tr>

                    <tr>
                        <td>Dicetak Oleh</td>
                        <td>:</td>
                        <td>{{ Auth::user()->name }}</td>
                    </tr>

                </table>

            </td>

            <td width="15%" valign="top">

                <table width="100%">

                    <tr>
                        <td width="35%">Tanggal Cetak</td>
                        <td width="3%">:</td>
                        <td>
                            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                        </td>
                    </tr>

                    <tr>
                        <td>Jam Cetak</td>
                        <td>:</td>
                        <td>
                            {{ \Carbon\Carbon::now()->format('H:i:s') }} WIB
                        </td>
                    </tr>

                </table>

            </td>

        </tr>

    </table>

    <br>

    <table>

        <thead>

            <tr>

                <th width="4%">No</th>

                <th width="10%">Tanggal</th>

                <th width="12%">Kode Transaksi</th>

                <th width="14%">Pelanggan</th>

                <th width="11%">Paket</th>

                <th width="6%">Berat</th>

                <th width="22%">Data Cucian</th>

                <th width="9%">Bayar</th>

                <th width="12%">Total</th>

            </tr>

        </thead>

        <tbody>

            @php

                $grandTotal = 0;

            @endphp

            @forelse($laporan as $item)

                @php

                    $grandTotal += $item->total_bayar;

                @endphp

                <tr>

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $item->created_at->format('d-m-Y') }}

                    </td>

                    <td>

                        {{ $item->kode_transaksi }}

                    </td>

                    <td>

                        {{ optional($item->cucian->pelanggan)->nama_pelanggan }}

                    </td>

                    <td>

                        {{ optional($item->cucian->paket_cucian)->nama_paket }}

                    </td>

                    <td class="text-center">

                        {{ $item->cucian->berat_pakaian ?? 0 }} Kg

                    </td>

                    <td>

                        <strong>List Cucian</strong>

                        <ul>

                            @foreach ($item->cucian->detail_cucian as $detail)
                                <li>

                                    {{ $detail->list_cucian->nama_list }}

                                    ({{ $detail->jumlah_pakaian }})
                                </li>
                            @endforeach

                        </ul>

                        @if ($item->cucian->cucian_pesanan_plus->count())
                            <br>

                            <strong>Pesanan Plus</strong>

                            <ul>

                                @foreach ($item->cucian->cucian_pesanan_plus as $plus)
                                    <li>

                                        {{ $plus->pesanan_plus->nama_pesanan }}

                                        x {{ $plus->jumlah_pesanan_plus }}

                                    </li>
                                @endforeach

                            </ul>
                        @endif

                    </td>

                    <td class="text-center">

                        {{ strtoupper($item->status_transaksi) }}

                    </td>

                    <td class="text-right">

                        Rp {{ number_format($item->total_bayar, 0, ',', '.') }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="9" class="text-center">

                        Tidak ada data transaksi.

                    </td>

                </tr>
            @endforelse

        </tbody>

        <tfoot>

            <tr>

                <td colspan="8" class="text-right">

                    GRAND TOTAL

                </td>

                <td class="text-right">

                    <strong>

                        Rp {{ number_format($grandTotal, 0, ',', '.') }}

                    </strong>

                </td>

            </tr>

        </tfoot>

    </table>

    <div class="footer">

        <div class="ttd">

            <p>

                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

            </p>

            <p>

                Mengetahui,

            </p>

            <br><br><br><br>

            <strong>

                Owner Laundry

            </strong>

        </div>

    </div>

</body>

</html>
