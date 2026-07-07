<?php

namespace App\Http\Controllers;

use App\Models\cucian;
use App\Models\transaksi;
use App\Models\detail_cucian;
use App\Models\pelanggan;
use App\Models\paket_cucian;
use App\Models\list_cucian;
use Illuminate\Http\Request;
use App\Models\cabanglandry;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class transaksicontroller extends Controller
{
    //
    public function showTransaksi()
    {
        $pelanggan = cucian::with('pelanggan')
            ->where('status', 'proses')
            ->orderBy('created_at', 'asc')
            ->get();

        $paket_cucian = paket_cucian::all();

        $list_cucian = list_cucian::all();

        $detail_cucian = detail_cucian::with('list_cucian')->get();

        $cucian = cucian::with([
            'pelanggan',
            'paket_cucian',
            'detail_cucian.list_cucian',
            'cucian_pesanan_plus.pesanan_plus'
        ])->get();

        $cabang = cabanglandry::orderBy('nama_cabang')->get();

        return view(
            'form.transaksi.show-all',
            compact(
                'pelanggan',
                'paket_cucian',
                'list_cucian',
                'detail_cucian',
                'cucian',
                'cabang'
            )
        );
    }

    public function getCucianTransaksi($id)
    {
        $cucian = cucian::with([
            'pelanggan',
            'paket_cucian',
            'detail_cucian.list_cucian',
            'cucian_pesanan_plus.pesanan_plus'
        ])->find($id);

        if (!$cucian) {
            return response()->json([
                'status' => 404,
                'message' => 'Data cucian tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 200,
            'cucian' => $cucian
        ]);
    }

    public function getTransaksi(Request $request)
    {
        if (!Auth::check()) {
            abort(401);
        }

        /*
    |--------------------------------------------------------------------------
    | Wajib memilih tanggal
    |--------------------------------------------------------------------------
    */
        if (
            !$request->filled('tanggal_awal') ||
            !$request->filled('tanggal_akhir')
        ) {
            return DataTables::of(collect())->make(true);
        }

        $user = Auth::user();

        $query = transaksi::with([
            'cucian.pelanggan',
            'user'
        ]);

        /*
    |--------------------------------------------------------------------------
    | Hak Akses
    |--------------------------------------------------------------------------
    | Level 0 = Super Admin
    | Level 2 = Admin
    | -> melihat seluruh transaksi
    |
    | Level 1 = Pegawai
    | -> hanya transaksi miliknya
    |--------------------------------------------------------------------------
    */

        if ((int)$user->level === 1) {

            $query->where('created_by', $user->id);
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Level
    |--------------------------------------------------------------------------
    */

        if ($request->filled('level')) {

            $query->whereHas('user', function ($q) use ($request) {

                $q->where('level', $request->level);

                /*
            |--------------------------------------------------------------------------
            | Jika memilih Pegawai maka bisa difilter cabang
            |--------------------------------------------------------------------------
            */

                if (
                    (int)$request->level === 1 &&
                    $request->filled('cabang')
                ) {

                    $q->where('cabanglandry_id', $request->cabang);
                }
            });
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Tanggal
    |--------------------------------------------------------------------------
    */

        $query->whereBetween('transaksis.created_at', [
            $request->tanggal_awal . ' 00:00:00',
            $request->tanggal_akhir . ' 23:59:59'
        ]);

        $permissionNames = DB::table('role_permission')
            ->join(
                'permissions',
                'permissions.id',
                '=',
                'role_permission.permission_id'
            )
            ->where('role_permission.role_id', $user->role_id)
            ->pluck('permissions.nama_permission')
            ->toArray();

        return DataTables::eloquent($query)

            ->addIndexColumn()

            ->addColumn('pelanggan', function ($transaksi) {

                return optional(
                    optional($transaksi->cucian)->pelanggan
                )->nama_pelanggan ?? '-';
            })

            ->addColumn('penginput', function ($transaksi) {

                return optional($transaksi->user)->name ?? '-';
            })

            ->editColumn('status_transaksi', function ($transaksi) {

                return ucfirst($transaksi->status_transaksi);
            })

            ->editColumn('total_bayar', function ($transaksi) {

                return 'Rp ' . number_format(
                    $transaksi->total_bayar,
                    0,
                    ',',
                    '.'
                );
            })

            ->addColumn('action', function ($transaksi) use ($permissionNames) {

                $btn = '';

                if (in_array('transaksi.update', $permissionNames)) {

                    $btn .= '
                <a href="javascript:void(0)"
                    data-id="' . $transaksi->id . '"
                    class="btn btn-primary btn-sm edit-transaksi">
                    Edit
                </a>';
                }

                if (in_array('transaksi.delete', $permissionNames)) {

                    $btn .= '
                <a href="javascript:void(0)"
                    data-id="' . $transaksi->id . '"
                    class="btn btn-danger btn-sm delete-transaksi">
                    Delete
                </a>';
                }

                if ($btn == '') {

                    $btn = '<span class="text-muted">No Actions Available</span>';
                }

                return $btn;
            })

            ->rawColumns([
                'action',
                'pelanggan',
                'penginput',
                'status_transaksi',
                'total_bayar'
            ])

            ->make(true);
    }

    // =========================== TRANSAKSI TUNAI ===========================
    // ============================ TRANSAKSI TUNAI ============================
    public function transaksiTunai(Request $request)
    {
        DB::beginTransaction();

        try {

            $cucian = cucian::findOrFail($request->cucian_id);

            transaksi::create([
                'kode_transaksi'   => $request->kode_transaksi,
                'cucian_id'        => $request->cucian_id,
                'status_transaksi' => 'tunai',
                'total_bayar'      => $cucian->total_harga
            ]);

            $cucian->update([
                'status' => 'selesai',
                'tanggal_keluar' => Carbon::now()->format('Y-m-d')
            ]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Pembayaran berhasil'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ]);
        }
    }


    // ============================ EDIT TRANSAKSI ============================
    public function editTransaksi($id)
    {
        $transaksi = transaksi::with([
            'cucian.pelanggan',
            'cucian.paket_cucian',
            'cucian.pesanan_plus',
            'cucian.detail_cucian.list_cucian'
        ])->find($id);

        if (!$transaksi) {

            return response()->json([
                'status' => 404,
                'message' => 'Data transaksi tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 200,
            'data' => [
                'id'              => $transaksi->id,
                'kode_transaksi'  => $transaksi->kode_transaksi,
                'status_transaksi' => $transaksi->status_transaksi,
                'total_bayar'     => $transaksi->total_bayar,
                'cucian'          => $transaksi->cucian
            ]
        ]);
    }


    // ============================ UPDATE TRANSAKSI ============================
    public function updateTransaksi(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'cucian_id' => 'required|exists:cucians,id',
        ]);

        if ($validator->fails()) {

            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ]);
        }

        DB::beginTransaction();

        try {

            $transaksi = transaksi::findOrFail($id);

            $cucian = cucian::findOrFail($request->cucian_id);

            $transaksi->update([
                'cucian_id'        => $request->cucian_id,
                'status_transaksi' => 'tunai',
                'total_bayar'      => $cucian->total_harga
            ]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Transaksi berhasil diperbarui'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function deleteTransaksi($id)
    {
        $transaksi = transaksi::find($id);
        $transaksi->delete();
        return response()->json([
            'status' => 200,
            'message' => 'Transaksi deleted successfully.'
        ]);
    }
    public function showReportTransaksi()
    {
        if (!Auth::check()) {
            abort(401);
        }

        $user = Auth::user();

        /*
    |--------------------------------------------------------------------------
    | Level 0 dan 2
    | Melihat seluruh cabang
    |--------------------------------------------------------------------------
    */

        if ((int)$user->level == 0 || (int)$user->level == 2) {

            $cabang = cabanglandry::orderBy('nama_cabang', 'asc')->get();
        }

        /*
    |--------------------------------------------------------------------------
    | Level 1
    | Hanya cabangnya sendiri
    |--------------------------------------------------------------------------
    */

        if ((int)$user->level == 1) {

            $cabang = cabanglandry::where(
                'id',
                $user->cabanglandry_id
            )->orderBy('nama_cabang', 'asc')->get();
        }

        return view(
            'report.report-harian',
            compact('cabang')
        );
    }
    public function getReportTransaksi(Request $request)
    {
        if (!Auth::check()) {
            abort(401);
        }

        if (
            !$request->filled('tanggal_awal') ||
            !$request->filled('tanggal_akhir')
        ) {
            return DataTables::of(collect())->with([
                'grand_total' => 0
            ])->make(true);
        }

        $user = Auth::user();

        $query = transaksi::query()

            ->join('pegawais', 'transaksis.created_by', '=', 'pegawais.id')

            ->leftJoin(
                'cabanglandries',
                'pegawais.cabanglandry_id',
                '=',
                'cabanglandries.id'
            )

            ->select(

                DB::raw('DATE(transaksis.created_at) as tanggal'),

                'pegawais.id as pegawai_id',

                'pegawais.name as pegawai',

                'cabanglandries.nama_cabang',

                DB::raw('COUNT(transaksis.id) as jumlah_transaksi'),

                DB::raw('SUM(transaksis.total_bayar) as total_pendapatan')

            )

            ->where('pegawais.level', 1);

        /*
    |--------------------------------------------------------------------------
    | Hak Akses
    |--------------------------------------------------------------------------
    */

        if ((int)$user->level == 1) {

            $query->where(
                'transaksis.created_by',
                $user->id
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Cabang
    |--------------------------------------------------------------------------
    */

        if ($request->filled('cabang')) {

            $query->where(
                'pegawais.cabanglandry_id',
                $request->cabang
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Tanggal
    |--------------------------------------------------------------------------
    */

        $query->whereBetween(
            'transaksis.created_at',
            [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]
        );

        /*
    |--------------------------------------------------------------------------
    | Group By
    |--------------------------------------------------------------------------
    */

        $query->groupBy(

            DB::raw('DATE(transaksis.created_at)'),

            'pegawais.id',

            'pegawais.name',

            'cabanglandries.nama_cabang'

        );

        /*
    |--------------------------------------------------------------------------
    | Grand Total
    |--------------------------------------------------------------------------
    */

        $grandTotal = transaksi::query()

            ->join('pegawais', 'transaksis.created_by', '=', 'pegawais.id')

            ->when((int)$user->level == 1, function ($q) use ($user) {

                $q->where(
                    'transaksis.created_by',
                    $user->id
                );
            })

            ->when($request->filled('cabang'), function ($q) use ($request) {

                $q->where(
                    'pegawais.cabanglandry_id',
                    $request->cabang
                );
            })

            ->whereBetween(
                'transaksis.created_at',
                [
                    $request->tanggal_awal . ' 00:00:00',
                    $request->tanggal_akhir . ' 23:59:59'
                ]
            )

            ->sum('transaksis.total_bayar');

        return DataTables::of($query)

            ->addIndexColumn()

            ->editColumn('tanggal', function ($row) {

                return Carbon::parse(
                    $row->tanggal
                )->format('d-m-Y');
            })

            ->editColumn('jumlah_transaksi', function ($row) {

                return number_format(
                    $row->jumlah_transaksi
                );
            })

            ->editColumn('total_pendapatan', function ($row) {

                return 'Rp ' . number_format(
                    $row->total_pendapatan,
                    0,
                    ',',
                    '.'
                );
            })

            ->with([
                'grand_total' => $grandTotal
            ])

            ->make(true);
    }

    public function cetakReportHarian(Request $request)
    {
        if (!Auth::check()) {
            abort(401);
        }

        $request->validate([
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date',
        ]);

        $user = Auth::user();

        $laporan = transaksi::with([
            'user',
            'cucian.pelanggan',
            'cucian.paket_cucian',
            'cucian.detail_cucian.list_cucian',
            'cucian.cucian_pesanan_plus.pesanan_plus'
        ]);

        /*
    |--------------------------------------------------------------------------
    | Hak Akses
    |--------------------------------------------------------------------------
    */

        if ((int)$user->level == 1) {

            $laporan->where(
                'created_by',
                $user->id
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Cabang
    |--------------------------------------------------------------------------
    */

        if ($request->filled('cabang')) {

            $laporan->whereHas('user', function ($q) use ($request) {

                $q->where(
                    'cabanglandry_id',
                    $request->cabang
                );
            });
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Tanggal
    |--------------------------------------------------------------------------
    */

        $laporan->whereBetween(
            'created_at',
            [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]
        );

        /*
    |--------------------------------------------------------------------------
    | Urutkan
    |--------------------------------------------------------------------------
    */

        $laporan = $laporan
            ->orderBy('created_at', 'ASC')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Nama Cabang
    |--------------------------------------------------------------------------
    */

        $nama_cabang = 'Semua Cabang';

        if ($request->filled('cabang')) {

            $cabang = cabanglandry::find($request->cabang);

            if ($cabang) {

                $nama_cabang = $cabang->nama_cabang;
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Grand Total
    |--------------------------------------------------------------------------
    */

        $grandTotal = $laporan->sum('total_bayar');

        /*
    |--------------------------------------------------------------------------
    | PDF
    |--------------------------------------------------------------------------
    */

        $pdf = Pdf::loadView(
            'cetak-report-pdf.cetak-report-harian',
            [
                'laporan'       => $laporan,
                'tanggal_awal'  => $request->tanggal_awal,
                'tanggal_akhir' => $request->tanggal_akhir,
                'nama_cabang'   => $nama_cabang,
                'grandTotal'    => $grandTotal,
            ]
        );

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream(
            'Report-Transaksi-Harian-' .
                Carbon::now()->format('dmYHis') .
                '.pdf'
        );
    }

    // report bulanan

    public function showReportTransaksiBulanan()
    {
        if (!Auth::check()) {
            abort(401);
        }

        $user = Auth::user();

        if (in_array((int)$user->level, [0, 2])) {

            $cabang = cabanglandry::orderBy('nama_cabang')->get();
        } else {

            $cabang = cabanglandry::where(
                'id',
                $user->cabanglandry_id
            )->get();
        }

        return view(
            'report.report-bulanan',
            compact('cabang')
        );
    }

    public function getReportTransaksiBulanan(Request $request)
    {
        if (!Auth::check()) {
            abort(401);
        }

        if (
            !$request->filled('bulan') ||
            !$request->filled('tahun')
        ) {

            return DataTables::of(collect())
                ->with([
                    'grand_total' => 0
                ])
                ->make(true);
        }

        $user = Auth::user();

        $query = transaksi::query()

            ->join(
                'pegawais',
                'transaksis.created_by',
                '=',
                'pegawais.id'
            )

            ->leftJoin(
                'cabanglandries',
                'pegawais.cabanglandry_id',
                '=',
                'cabanglandries.id'
            )

            ->select(

                DB::raw('MONTH(transaksis.created_at) as bulan_angka'),

                DB::raw('YEAR(transaksis.created_at) as tahun'),

                'pegawais.id as pegawai_id',

                'pegawais.name as pegawai',

                'cabanglandries.nama_cabang',

                DB::raw('COUNT(transaksis.id) as jumlah_transaksi'),

                DB::raw('SUM(transaksis.total_bayar) as total_pendapatan')

            )

            ->where('pegawais.level', 1);

        /*
    |--------------------------------------------------------------------------
    | Hak Akses
    |--------------------------------------------------------------------------
    */

        if ((int)$user->level == 1) {

            $query->where(
                'transaksis.created_by',
                $user->id
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Cabang
    |--------------------------------------------------------------------------
    */

        if ($request->filled('cabang')) {

            $query->where(
                'pegawais.cabanglandry_id',
                $request->cabang
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Bulan
    |--------------------------------------------------------------------------
    */

        $query->whereMonth(
            'transaksis.created_at',
            $request->bulan
        )
            ->whereYear(
                'transaksis.created_at',
                $request->tahun
            );

        /*
    |--------------------------------------------------------------------------
    | Group By
    |--------------------------------------------------------------------------
    */

        $query->groupBy(

            DB::raw('MONTH(transaksis.created_at)'),

            DB::raw('YEAR(transaksis.created_at)'),

            'pegawais.id',

            'pegawais.name',

            'cabanglandries.nama_cabang'

        );

        /*
    |--------------------------------------------------------------------------
    | Grand Total
    |--------------------------------------------------------------------------
    */

        $grandTotal = transaksi::query()

            ->join(
                'pegawais',
                'transaksis.created_by',
                '=',
                'pegawais.id'
            )

            ->when((int)$user->level == 1, function ($q) use ($user) {

                $q->where(
                    'transaksis.created_by',
                    $user->id
                );
            })

            ->when($request->filled('cabang'), function ($q) use ($request) {

                $q->where(
                    'pegawais.cabanglandry_id',
                    $request->cabang
                );
            })

            ->whereMonth(
                'transaksis.created_at',
                $request->bulan
            )

            ->whereYear(
                'transaksis.created_at',
                $request->tahun
            )

            ->sum('transaksis.total_bayar');

        return DataTables::of($query)

            ->addIndexColumn()

            ->addColumn('bulan', function ($row) {

                return Carbon::create()

                    ->month($row->bulan_angka)

                    ->translatedFormat('F')

                    . ' ' . $row->tahun;
            })

            ->editColumn('jumlah_transaksi', function ($row) {

                return number_format(
                    $row->jumlah_transaksi
                );
            })

            ->editColumn('total_pendapatan', function ($row) {

                return 'Rp ' . number_format(
                    $row->total_pendapatan,
                    0,
                    ',',
                    '.'
                );
            })

            ->with([
                'grand_total' => $grandTotal
            ])

            ->make(true);
    }

    public function cetakReportBulanan(Request $request)
    {
        if (!Auth::check()) {
            abort(401);
        }

        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
        ]);

        $user = Auth::user();

        $laporan = transaksi::with([
            'user',
            'cucian.pelanggan',
            'cucian.paket_cucian',
            'cucian.detail_cucian.list_cucian',
            'cucian.cucian_pesanan_plus.pesanan_plus'
        ]);

        /*
    |--------------------------------------------------------------------------
    | Hak Akses
    |--------------------------------------------------------------------------
    */

        if ((int)$user->level == 1) {

            $laporan->where(
                'created_by',
                $user->id
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Cabang
    |--------------------------------------------------------------------------
    */

        if ($request->filled('cabang')) {

            $laporan->whereHas('user', function ($q) use ($request) {

                $q->where(
                    'cabanglandry_id',
                    $request->cabang
                );
            });
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Bulan
    |--------------------------------------------------------------------------
    */

        $laporan

            ->whereMonth('created_at', $request->bulan)

            ->whereYear('created_at', $request->tahun);

        /*
    |--------------------------------------------------------------------------
    | Urutkan
    |--------------------------------------------------------------------------
    */

        $laporan = $laporan
            ->orderBy('created_at')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Nama Cabang
    |--------------------------------------------------------------------------
    */

        $nama_cabang = 'Semua Cabang';

        if ($request->filled('cabang')) {

            $cabang = cabanglandry::find($request->cabang);

            if ($cabang) {

                $nama_cabang = $cabang->nama_cabang;
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Grand Total
    |--------------------------------------------------------------------------
    */

        $grandTotal = $laporan->sum('total_bayar');

        /*
    |--------------------------------------------------------------------------
    | Generate PDF
    |--------------------------------------------------------------------------
    */

        $pdf = Pdf::loadView(
            'cetak-report-pdf.cetak-report-bulanan',
            [
                'laporan'     => $laporan,
                'bulan'       => $request->bulan,
                'tahun'       => $request->tahun,
                'nama_cabang' => $nama_cabang,
                'grandTotal'  => $grandTotal,
            ]
        );

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream(
            'Report-Transaksi-Bulanan-' .
                Carbon::now()->format('dmYHis') .
                '.pdf'
        );
    }
}
