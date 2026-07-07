<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\pesanan_plus;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class pesanan_pluscontroller extends Controller
{
    //
    public function showPlus()
    {
        return view('form.pesanan-plus.show-all');
    }
    public function getPlus()
    {
        $plus = pesanan_plus::orderBy('created_at', 'asc')->get();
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
        return DataTables::of($plus)
            ->addIndexColumn()
            ->editColumn('harga_pesanan_plus', function ($plus) {
                return 'Rp ' . number_format($plus->harga_pesanan_plus, 0, ',', '.');
            })
            ->addColumn('action', function ($plus) use ($permissionNames) {
                $btn = '';
                if (in_array('pesanan_plus.update', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)" data-id="' . $plus->id . '" class="btn btn-primary btn-sm edit-plus">Edit</a> ';
                }
                if (in_array('pesanan_plus.delete', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)" data-id="' . $plus->id . '" class="btn btn-danger btn-sm delete-plus">Delete</a>';
                }
                if($btn == '') {
                    $btn = '<span class="text-muted">No Actions Available</span>';
                }
                return $btn;
            })
            ->make(true);
    }

    public function simpanPlus(Request $request)
    {
        $validate = Validator::make(request()->all(), [
            'kode_pesanan_plus' => 'required|unique:pesanan_pluses',
            'nama_pesanan_plus' => 'required',
            'harga_pesanan_plus' => 'required|numeric',
            'deskripsi' => 'nullable',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $plus = new pesanan_plus();
        $plus->kode_pesanan_plus = $request->kode_pesanan_plus;
        $plus->nama_pesanan_plus = $request->nama_pesanan_plus;
        $plus->harga_pesanan_plus = $request->harga_pesanan_plus;
        $plus->deskripsi_pesanan_plus = $request->deskripsi_pesanan_plus;
        $plus->save();

        return response()->json([
            'status' => 200,
            'message' => 'Plus saved successfully.'
        ]);
    }

    public function editPlus($id)
    {
        $plus = pesanan_plus::find($id);
        return response()->json($plus);
    }

    public function updatePlus(Request $request, $id)
    {
        $validate = Validator::make(request()->all(), [
            'kode_pesanan_plus' => 'required|unique:pesanan_pluses,kode_pesanan_plus,' . $id,
            'nama_pesanan_plus' => 'required',
            'harga_pesanan_plus' => 'required|numeric',
            'deskripsi_pesanan_plus' => 'nullable',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $plus = pesanan_plus::find($id);
        $plus->kode_pesanan_plus = $request->kode_pesanan_plus;
        $plus->nama_pesanan_plus = $request->nama_pesanan_plus;
        $plus->harga_pesanan_plus = $request->harga_pesanan_plus;
        $plus->deskripsi_pesanan_plus = $request->deskripsi_pesanan_plus;
        $plus->save();

        return response()->json([
            'status' => 200,
            'message' => 'Plus updated successfully.'
        ]);
    }

    public function deletePlus($id)
    {
        $plus = pesanan_plus::find($id);
        $plus->delete();
        return response()->json([
            'status' => 200,
            'message' => 'Plus deleted successfully.'
        ]);
    }
}
