<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelanggan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;


class pelanggancontroller extends Controller
{
    //
    public function showPelanggan()
    {
        return view('form.pelanggan.show-all');
    }


    public function getPelanggan()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // =====================================================
        // FILTER DATA
        // =====================================================
        if (in_array($user->level, [0, 2])) {

            // Super Admin & Admin
            // Melihat semua pelanggan
            $pelanggan = pelanggan::orderBy('created_at', 'asc')
                ->get();
        } else {

            // Pegawai (Level 1)
            // Hanya melihat pelanggan yang dibuat
            // pegawai level 1 pada cabang yang sama.
            $pegawaiIds = User::where('level', 1)
                ->where('cabanglandry_id', $user->cabanglandry_id)
                ->pluck('id');

            $pelanggan = pelanggan::whereIn('created_by', $pegawaiIds)
                ->orderBy('created_at', 'asc')
                ->get();
        }

        // =====================================================
        // PERMISSION
        // =====================================================
        $permissionNames = DB::table('role_permission')
            ->join('permissions', 'permissions.id', '=', 'role_permission.permission_id')
            ->where('role_permission.role_id', $user->role_id)
            ->pluck('permissions.nama_permission')
            ->toArray();

        return DataTables::of($pelanggan)
            ->addIndexColumn()

            ->addColumn('action', function ($pelanggan) use ($permissionNames) {

                $btn = '';

                if (in_array('pelanggan.update', $permissionNames)) {
                    $btn .= '
                    <a href="javascript:void(0)"
                        data-id="' . $pelanggan->id . '"
                        class="btn btn-primary btn-sm editPelanggan">
                        Edit
                    </a> ';
                }

                if (in_array('pelanggan.delete', $permissionNames)) {
                    $btn .= '
                    <a href="javascript:void(0)"
                        data-id="' . $pelanggan->id . '"
                        class="btn btn-danger btn-sm delete-pelanggan">
                        Delete
                    </a>';
                }

                if ($btn == '') {
                    $btn = '<span class="text-muted">No Actions Available</span>';
                }

                return $btn;
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    public function generateKodePelanggan()
    {
        $pegawai = Auth::user();

        $kodePegawai = strtoupper($pegawai->username);

        $tanggal = Carbon::now()->format('dmY');

        $prefix = $kodePegawai . $tanggal;

        $lastPelanggan = pelanggan::where('created_by', $pegawai->id)
            ->where('kode_pelanggan', 'like', $prefix . '%')
            ->orderBy('kode_pelanggan', 'desc')
            ->first();

        if ($lastPelanggan) {
            $lastNumber = (int) substr($lastPelanggan->kode_pelanggan, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $kode = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return response()->json([
            'kode' => $kode
        ]);
    }

    /**
     * Simpan Pelanggan
     */
    public function simpanPelanggan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required|string|max:255',
            'no_telp'        => 'required|string|max:20',
            'alamat'         => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()
            ]);
        }

        // Generate ulang agar tetap unik
        $pegawai = Auth::user();

        $kodePegawai = strtoupper($pegawai->username);
        $tanggal = Carbon::now()->format('dmY');
        $prefix = $kodePegawai . $tanggal;

        $lastPelanggan = pelanggan::where('created_by', $pegawai->id)
            ->where('kode_pelanggan', 'like', $prefix . '%')
            ->orderBy('kode_pelanggan', 'desc')
            ->first();

        if ($lastPelanggan) {
            $lastNumber = (int) substr($lastPelanggan->kode_pelanggan, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $kode = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $pelanggan = new pelanggan();
        $pelanggan->kode_pelanggan = $kode;
        $pelanggan->nama_pelanggan = $request->nama_pelanggan;
        $pelanggan->no_telp = $request->no_telp;
        $pelanggan->alamat = $request->alamat;
        $pelanggan->created_by = Auth::id();
        $pelanggan->save();

        return response()->json([
            'status' => 200,
            'message' => 'Pelanggan berhasil disimpan.'
        ]);
    }

    public function editPelanggan($id)
    {
        $pelanggan = pelanggan::find($id);
        return response()->json($pelanggan);
    }

    public function updatePelanggan(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'kode_pelanggan' => 'required|unique:pelanggans,kode_pelanggan,' . $id,
            'nama_pelanggan' => 'required',
            'no_telp' => 'required',
            'alamat' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $pelanggan = pelanggan::find($id);
        $pelanggan->kode_pelanggan = $request->kode_pelanggan;
        $pelanggan->nama_pelanggan = $request->nama_pelanggan;
        $pelanggan->no_telp = $request->no_telp;
        $pelanggan->alamat = $request->alamat;
        $pelanggan->created_by = auth()->user()->id;
        $pelanggan->save();

        return response()->json([
            'status' => 200,
            'message' => 'Pelanggan updated successfully.'
        ]);
    }

    public function deletePelanggan($id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        $pelanggan->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
