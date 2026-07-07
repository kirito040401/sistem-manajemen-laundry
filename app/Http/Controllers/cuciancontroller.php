<?php

namespace App\Http\Controllers;

use App\Models\cucian;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\detail_cucian;
use Illuminate\Support\Facades\Validator;
use App\Models\pelanggan;
use App\Models\paket_cucian;
use App\Models\pesanan_plus;
use App\Models\cucian_pesanan_plus;
use App\Models\list_cucian;
use Illuminate\Support\Str;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class cuciancontroller extends Controller
{
    //
    public function showCucian()
    {

        $user = Auth::user();

        if (in_array($user->level, [0, 2])) {

            // Super Admin & Admin melihat semua pelanggan
            $pelanggan = pelanggan::orderBy('nama_pelanggan', 'asc')
                ->pluck('nama_pelanggan', 'id');
        } else {

            // Pegawai hanya melihat pelanggan pada cabangnya
            $pelanggan = pelanggan::join('pegawais', 'pegawais.id', '=', 'pelanggans.created_by')
                ->where('pegawais.level', 1)
                ->where('pegawais.cabanglandry_id', $user->cabanglandry_id)
                ->orderBy('pelanggans.nama_pelanggan', 'asc')
                ->pluck('pelanggans.nama_pelanggan', 'pelanggans.id');
        }

        $paket_cucian = paket_cucian::all();
        $list_cucian = list_cucian::all();
        $pesanan_plus = pesanan_plus::all();

        return view('form.cucian.show-all', compact('pelanggan', 'paket_cucian', 'list_cucian', 'pesanan_plus'));
    }
    public function getCucian()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // =====================================================
        // FILTER DATA
        // =====================================================

        $query = Cucian::with(['pelanggan', 'user']);

        // Hanya pegawai yang difilter
        if ($user->level == 1) {

            $query->join('pegawais', 'pegawais.id', '=', 'cucians.created_by')
                ->where('pegawais.level', 1)
                ->where('pegawais.cabanglandry_id', $user->cabanglandry_id)
                ->select('cucians.*');
        }

        // Superadmin & Admin melihat seluruh data
        $cucian = $query->orderBy('cucians.created_at', 'asc')->get();

        // =====================================================
        // PERMISSION
        // =====================================================

        $permissionNames = DB::table('role_permission')
            ->join('permissions', 'permissions.id', '=', 'role_permission.permission_id')
            ->where('role_permission.role_id', $user->role_id)
            ->pluck('permissions.nama_permission')
            ->toArray();

        return DataTables::of($cucian)

            ->addIndexColumn()

            ->editColumn('nama_pelanggan', function ($cucian) {
                return optional($cucian->pelanggan)->nama_pelanggan ?? 'No Name';
            })

            ->editColumn('tanggal_masuk', function ($cucian) {
                return date('d-m-Y', strtotime($cucian->tanggal_masuk));
            })

            ->editColumn('status', function ($cucian) {

                if ($cucian->status == 'selesai') {
                    return '<span class="badge badge-success">Lunas</span>';
                }

                return '<span class="badge badge-warning">Belum Bayar</span>';
            })

            ->editColumn('tanggal_keluar', function ($cucian) {

                if ($cucian->tanggal_keluar) {
                    return date('d-m-Y', strtotime($cucian->tanggal_keluar));
                }

                return '<span class="badge badge-warning">Belum Keluar</span>';
            })

            ->addColumn('action', function ($cucian) use ($permissionNames) {

                $button = '';

                if (in_array('cucian.update', $permissionNames)) {
                    $button .= '
                    <a href="javascript:void(0)"
                        data-id="' . $cucian->id . '"
                        class="btn btn-primary btn-sm editCucian">
                        Edit
                    </a> ';
                }

                if (in_array('cucian.delete', $permissionNames)) {
                    $button .= '
                    <a href="javascript:void(0)"
                        data-id="' . $cucian->id . '"
                        class="btn btn-danger btn-sm deleteCucian">
                        Delete
                    </a> ';
                }

                if ($cucian->status != 'selesai') {

                    if (in_array('cucian.bayar', $permissionNames)) {
                        $button .= '
                        <a href="javascript:void(0)"
                            data-id="' . $cucian->id . '"
                            class="btn btn-success btn-sm bayarCucian">
                            Bayar
                        </a> ';
                    }
                } else {

                    if (in_array('cucian.struk', $permissionNames)) {
                        $button .= '
                        <a href="javascript:void(0)"
                            data-id="' . $cucian->id . '"
                            class="btn btn-info btn-sm strukCucian">
                            Struk
                        </a>';
                    }
                }

                if ($button == '') {
                    $button = '<span class="text-muted">No Actions Available</span>';
                }

                return $button;
            })

            ->rawColumns([
                'status',
                'tanggal_keluar',
                'action'
            ])

            ->make(true);
    }
    public function generateKodeCucian()
    {
        $pegawai = Auth::user();

        // Ambil 4 karakter pertama username
        $kodePegawai = strtoupper(substr($pegawai->username, 0, 4));

        // Format tanggal
        $tanggal = Carbon::now()->format('dmy');

        // Prefix
        $prefix = 'C' . $kodePegawai . $tanggal;

        $last = cucian::where('created_by', $pegawai->id)
            ->where('kode_cucian', 'like', $prefix . '%')
            ->orderByDesc('kode_cucian')
            ->first();

        if ($last) {
            $nomor = (int) substr($last->kode_cucian, -4) + 1;
        } else {
            $nomor = 1;
        }

        return response()->json([
            'kode' => $prefix . str_pad($nomor, 4, '0', STR_PAD_LEFT)
        ]);
    }

    /**
     * ==========================================================
     * SIMPAN CUCIAN
     * ==========================================================
     */
    public function simpanCucian(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'pelanggan_id' => 'required|exists:pelanggans,id',
            'paket_cucian_id' => 'required|exists:paket_cucians,id',

            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'nullable|date|after_or_equal:tanggal_masuk',

            'berat_pakaian' => 'required|numeric|min:1',

            'list_cucian_id' => 'required|array|min:1',
            'list_cucian_id.*' => 'required|exists:list_cucians,id',

            'jumlah_pakaian' => 'required|array|min:1',
            'jumlah_pakaian.*' => 'required|integer|min:1',

            'cucian_pesanan_plus' => 'nullable|array',

            'cucian_pesanan_plus.*.pesanan_plus_id'
            => 'nullable|exists:pesanan_pluses,id',

            'cucian_pesanan_plus.*.jumlah_pesanan_plus'
            => 'nullable|integer|min:1',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ]);
        }

        if (count($request->list_cucian_id) != count($request->jumlah_pakaian)) {
            return response()->json([
                'status' => 400,
                'message' => 'Jumlah detail cucian tidak sesuai.'
            ]);
        }

        DB::beginTransaction();

        try {

            $pegawai = Auth::user();

            // ===========================
            // Generate Kode Cucian
            // ===========================

            $kodePegawai = strtoupper(substr($pegawai->username ?? 'USER', 0, 4));

            $tanggal = Carbon::now()->format('dmy');

            $prefix = 'C' . $kodePegawai . $tanggal;

            $last = cucian::where('created_by', $pegawai->id)
                ->where('kode_cucian', 'like', $prefix . '%')
                ->orderByDesc('kode_cucian')
                ->first();

            $nomor = $last
                ? ((int) substr($last->kode_cucian, -4)) + 1
                : 1;

            $kodeCucian = $prefix . str_pad($nomor, 4, '0', STR_PAD_LEFT);

            // ===========================
            // Ambil Paket
            // ===========================

            $paket = paket_cucian::findOrFail($request->paket_cucian_id);

            $hargaPaket = $paket->harga ?? 0;

            // ===========================
            // Hitung Pesanan Plus
            // ===========================

            $totalHargaPesananPlus = 0;

            $cucianPesananPlus = [];

            foreach (($request->input('cucian_pesanan_plus', [])) as $item) {

                if (
                    empty($item['pesanan_plus_id']) ||
                    empty($item['jumlah_pesanan_plus'])
                ) {
                    continue;
                }

                $pesanan = pesanan_plus::find($item['pesanan_plus_id']);

                if (!$pesanan) {
                    continue;
                }

                $jumlah = (int) $item['jumlah_pesanan_plus'];

                $subtotal = $jumlah * $pesanan->harga_pesanan_plus;

                $totalHargaPesananPlus += $subtotal;

                $cucianPesananPlus[] = [

                    'pesanan_plus_id' => $pesanan->id,
                    'jumlah_pesanan_plus' => $jumlah,
                    'harga_pesanan_plus' => $pesanan->harga_pesanan_plus,
                    'total_harga_pesanan_plus' => $subtotal,

                ];
            }

            // ===========================
            // Total Harga
            // ===========================

            $totalHarga = ($hargaPaket * $request->berat_pakaian) + $totalHargaPesananPlus;

            // ===========================
            // Simpan Cucian
            // ===========================

            $cucian = cucian::create([

                'kode_cucian' => $kodeCucian,
                'pelanggan_id' => $request->pelanggan_id,
                'paket_cucian_id' => $request->paket_cucian_id,

                'tanggal_masuk' => $request->tanggal_masuk,
                'tanggal_keluar' => $request->tanggal_keluar,

                'berat_pakaian' => $request->berat_pakaian,

                'total_harga' => $totalHarga,

                'created_by' => Auth::id(),

            ]);

            // ===========================
            // Simpan Detail Cucian
            // ===========================

            foreach ($request->list_cucian_id as $index => $listId) {

                detail_cucian::create([

                    'cucian_id' => $cucian->id,
                    'list_cucian_id' => $listId,
                    'jumlah_pakaian' => $request->jumlah_pakaian[$index],

                ]);
            }

            // ===========================
            // Simpan Pesanan Plus
            // ===========================

            if (!empty($cucianPesananPlus)) {

                foreach ($cucianPesananPlus as $item) {

                    cucian_pesanan_plus::create([

                        'cucian_id' => $cucian->id,
                        'pesanan_plus_id' => $item['pesanan_plus_id'],
                        'jumlah_pesanan_plus' => $item['jumlah_pesanan_plus'],
                        'harga_pesanan_plus' => $item['harga_pesanan_plus'],
                        'total_harga_pesanan_plus' => $item['total_harga_pesanan_plus'],

                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Data cucian berhasil disimpan.',
                'data' => $cucian
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }

    public function bayar(Request $request)
    {
        $request->validate([
            'cucian_id' => 'required',
            'status_transaksi' => 'required',
            'total_bayar' => 'required'
        ]);

        $cucian = Cucian::findOrFail($request->cucian_id);

        // cek jika sudah dibayar
        $cek = Transaksi::where('cucian_id', $cucian->id)->first();

        if ($cek) {
            return response()->json([
                'status' => 400,
                'message' => 'Cucian sudah dibayar'
            ]);
        }

        // simpan transaksi
        Transaksi::create([
            'id' => (string) Str::uuid(),
            'kode_transaksi' => 'TRX-' . time(),
            'cucian_id' => $cucian->id,
            'status_transaksi' => $request->status_transaksi,
            'total_bayar' => $request->total_bayar,
            'created_by' => auth()->user()->id
        ]);

        // update status cucian
        $cucian->update([
            'status' => 'selesai',
            'tanggal_keluar' => now()
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Pembayaran berhasil'
        ]);
    }

    public function editCucian($id)
    {
        $cucian = Cucian::with([
            'pelanggan',
            'paket_cucian',
            'detail_cucian.list_cucian',
            'cucian_pesanan_plus.pesanan_plus'
        ])->find($id);

        if (!$cucian) {
            return response()->json([
                'status' => 404,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 200,
            'data' => [
                'id' => $cucian->id,
                'kode_cucian' => $cucian->kode_cucian,
                'pelanggan_id' => $cucian->pelanggan_id,
                'paket_cucian_id' => $cucian->paket_cucian_id,

                'tanggal_masuk' => $cucian->tanggal_masuk,
                'tanggal_keluar' => $cucian->tanggal_keluar,
                'berat_pakaian' => $cucian->berat_pakaian,
                'total_harga' => $cucian->total_harga,

                // relasi pelanggan
                'pelanggan' => [
                    'id' => optional($cucian->pelanggan)->id,
                    'kode_pelanggan' => optional($cucian->pelanggan)->kode_pelanggan,
                    'nama_pelanggan' => optional($cucian->pelanggan)->nama_pelanggan,
                ],

                // relasi paket
                'paket_cucian' => [
                    'id' => optional($cucian->paket_cucian)->id,
                    'nama_paket' => optional($cucian->paket_cucian)->nama_paket,
                    'harga' => optional($cucian->paket_cucian)->harga,
                ],

                // relasi pesanan tambahan
                'cucian_pesanan_plus' => $cucian->cucian_pesanan_plus->map(function ($item) {

                    return [

                        'id' => $item->id,

                        'pesanan_plus_id' => $item->pesanan_plus_id,

                        'jumlah_pesanan_plus' => $item->jumlah_pesanan_plus,

                        'harga_pesanan_plus' => $item->harga_pesanan_plus,

                        'total_harga_pesanan_plus' => $item->total_harga_pesanan_plus,

                        'pesanan_plus' => [
                            'id' => optional($item->pesanan_plus)->id,
                            'nama_pesanan_plus' => optional($item->pesanan_plus)->nama_pesanan_plus,
                        ]

                    ];
                }),

                // detail pakaian
                'detail_cucian' => $cucian->detail_cucian->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'list_cucian_id' => $item->list_cucian_id,
                        'jumlah_pakaian' => $item->jumlah_pakaian,

                        'list_cucian' => [
                            'id' => optional($item->list_cucian)->id,
                            'kode_cucian' => optional($item->list_cucian)->kode_cucian,
                            'nama_list' => optional($item->list_cucian)->nama_list,
                        ]
                    ];
                })->values()
            ]
        ]);
    }


    public function updateCucian(Request $request, $id)
    {
        $request->validate([
            'kode_cucian' => 'required|unique:cucians,kode_cucian,' . $id,
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'paket_cucian_id' => 'required|exists:paket_cucians,id',

            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'nullable|date',

            'berat_pakaian' => 'required|numeric|min:1',

            'list_cucian_id' => 'required|array|min:1',
            'list_cucian_id.*' => 'required|exists:list_cucians,id',

            'jumlah_pakaian' => 'required|array|min:1',
            'jumlah_pakaian.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {

            $cucian = cucian::findOrFail($id);

            $paket = paket_cucian::findOrFail($request->paket_cucian_id);

            $hargaPesananPlus = 0;

            if (!empty($request->pesanan_plus_id)) {

                $pesananPlus = pesanan_plus::find($request->pesanan_plus_id);

                if ($pesananPlus) {
                    $hargaPesananPlus = $pesananPlus->harga_pesanan_plus;
                }
            }

            $totalHarga = ($paket->harga * $request->berat_pakaian) + $hargaPesananPlus;

            $cucian->update([
                'kode_cucian'     => $request->kode_cucian,
                'pelanggan_id'    => $request->pelanggan_id,
                'paket_cucian_id' => $request->paket_cucian_id,
                'tanggal_masuk'   => $request->tanggal_masuk,
                'tanggal_keluar'  => $request->tanggal_keluar,
                'berat_pakaian'   => $request->berat_pakaian,
                'total_harga'     => $totalHarga,
                'created_by'      => auth()->user()->id
            ]);

            // hapus detail lama
            detail_cucian::where('cucian_id', $cucian->id)->delete();

            // simpan detail baru
            foreach ($request->list_cucian_id as $i => $list) {

                detail_cucian::create([
                    'cucian_id' => $cucian->id,
                    'list_cucian_id' => $list,
                    'jumlah_pakaian' => $request->jumlah_pakaian[$i],
                ]);
            }

            //hapus cucian pesanan plus lama
            cucian_pesanan_plus::where('cucian_id', $cucian->id)->delete();

            // simpan cucian pesanan plus baru
            if (!empty($cucianPesananPlus)) {

                foreach ($cucianPesananPlus as $item) {

                    cucian_pesanan_plus::create([

                        'cucian_id'                 => $cucian->id,
                        'pesanan_plus_id'           => $item['pesanan_plus_id'],
                        'jumlah_pesanan_plus'       => $item['jumlah_pesanan_plus'],
                        'harga_pesanan_plus'        => $item['harga_pesanan_plus'],
                        'total_harga_pesanan_plus'  => $item['total_harga_pesanan_plus'],

                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Data cucian berhasil diperbarui'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteCucian($id)
    {
        $cucian = cucian::find($id);
        if ($cucian) {
            $cucian->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Cucian deleted successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Cucian not found.'
            ]);
        }
    }

    //detail cucian
}
