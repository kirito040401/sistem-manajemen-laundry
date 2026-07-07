<?php

namespace App\Http\Controllers;

use App\Models\cabanglandry;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class cabangcontroller extends Controller
{
    //
    public function showCabang()
    {
        return view('form.cabang.show-all');
    }

    public function getCabang()
    {
        $cabang = cabanglandry::orderBy('created_at', 'asc')->get();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $permissionNames = [];

        if ($user) {
            $permissionNames = DB::table('role_permission')
                ->join('permissions', 'permissions.id', '=', 'role_permission.permission_id')
                ->where('role_permission.role_id', $user->role_id)
                ->pluck('permissions.nama_permission')
                ->toArray();
        }
        return DataTables::of($cabang)
            ->addIndexColumn()
            ->editColumn('photo_cabang', function ($cabang) {

                if ($cabang->photo_cabang) {
                    return '<img src="' . asset('storage/' . $cabang->photo_cabang) . '"
                class="img-thumbnail"
                width="100"
                height="100">';
                }

                return '<img src="' . asset('backend/src/images/user.png') . '"
            class="img-thumbnail"
            width="100"
            height="100">';
            })
            ->addColumn('action', function ($cabang) use ($permissionNames) {
                $btn = '';

                if (in_array('cabang.update', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)" data-id="' . $cabang->id . '" class="btn btn-primary btn-sm edit-cabang">Edit</a> ';
                }

                if (in_array('cabang.delete', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)" data-id="' . $cabang->id . '" class="btn btn-danger btn-sm delete-cabang">Delete</a>';
                }

                if($btn==''){
                    $btn = '<span class="text-muted">No Actions Available</span>';
                }
                return $btn;
            })
            ->rawColumns(['action', 'photo_cabang'])
            ->make(true);
    }

    public function simpanCabang(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'kode_cabang' => 'required|unique:cabanglandries',
            'nama_cabang' => 'required',
            'alamat_cabang' => 'required',
            'telp_cabang' => 'required',
            'photo_cabang' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $cabang = new cabanglandry();
        $cabang->kode_cabang = $request->kode_cabang;
        $cabang->nama_cabang = $request->nama_cabang;
        $cabang->alamat_cabang = $request->alamat_cabang;
        $cabang->telp_cabang = $request->telp_cabang;

        if ($request->hasFile('photo_cabang')) {
            $path = $request->file('photo_cabang')
                ->store('cabang', 'public');

            $cabang->photo_cabang = $path;
        }

        $cabang->save();

        return response()->json([
            'status' => 200,
            'message' => 'Cabang saved successfully.'
        ]);
    }

    public function editCabang($id)
    {
        $cabang = cabanglandry::find($id);
        return response()->json([
            'id' => $cabang->id,
            'kode_cabang' => $cabang->kode_cabang,
            'nama_cabang' => $cabang->nama_cabang,
            'alamat_cabang' => $cabang->alamat_cabang,
            'telp_cabang' => $cabang->telp_cabang,
            'photo_cabang' => $cabang->photo_cabang,
        ]);
    }

    public function updateCabang(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'kode_cabang' => 'required',
            'nama_cabang' => 'required',
            'alamat_cabang' => 'required',
            'telp_cabang' => 'required',
            'photo_cabang' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $cabang = cabanglandry::findOrFail($id);

        $cabang->kode_cabang = $request->kode_cabang;
        $cabang->nama_cabang = $request->nama_cabang;
        $cabang->alamat_cabang = $request->alamat_cabang;
        $cabang->telp_cabang = $request->telp_cabang;

        if ($request->hasFile('photo_cabang')) {

            // hapus foto lama
            if (
                $cabang->photo_cabang &&
                Storage::disk('public')->exists($cabang->photo_cabang)
            ) {

                Storage::disk('public')->delete($cabang->photo_cabang);
            }

            // simpan foto baru
            $path = $request->file('photo_cabang')
                ->store('cabang', 'public');

            $cabang->photo_cabang = $path;
        }

        $cabang->save();

        return response()->json([
            'status' => 200,
            'message' => 'Cabang updated successfully.'
        ]);
    }

    public function deleteCabang($id)
    {
        $cabang = cabanglandry::findOrFail($id);

        if (
            $cabang->photo_cabang &&
            Storage::disk('public')->exists($cabang->photo_cabang)
        ) {

            Storage::disk('public')->delete($cabang->photo_cabang);
        }

        $cabang->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Cabang deleted successfully.'
        ]);
    }
}
