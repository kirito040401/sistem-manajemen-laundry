<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\paket_cucian;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class paket_cuciancontroller extends Controller
{
    //
    public function showPaketCucian()
    {
        return view('form.paket-cucian.show-all');
    }
    public function getPaketCucian()
    {
        $paket_cucian = paket_cucian::orderBy('created_at', 'asc')->get();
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
        return DataTables::of($paket_cucian)
            ->addIndexColumn()
            ->editColumn('harga', function ($paket_cucian) {
                return 'Rp ' . number_format($paket_cucian->harga, 0, ',', '.');
            })
            ->addColumn('action', function ($paket_cucian) use ($permissionNames) {
                $button = '';

                if (in_array('paket-cucian.update', $permissionNames)) {
                    $button .= '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $paket_cucian->id . '" data-original-title="Edit" class="edit btn btn-primary btn-sm editPaketCucian">Edit</a>';
                    $button .= '&nbsp;&nbsp;';
                }

                if (in_array('paket-cucian.delete', $permissionNames)) {
                    $button .= '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $paket_cucian->id . '" data-original-title="Delete" class="delete btn btn-danger btn-sm deletePaketCucian">Delete</a>';
                }

                if ($button == '') {
                    $button = '<span class="text-muted">No Actions Available</span>';
                }

                return $button;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function simpanPaketCucian(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'nama_paket' => 'required|unique:paket_cucians',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
        ]);
        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $paket_cucian = new paket_cucian();
        $paket_cucian->nama_paket = $request->nama_paket;
        $paket_cucian->harga = $request->harga;
        $paket_cucian->deskripsi = $request->deskripsi;
        $paket_cucian->save();

        return response()->json([
            'status' => 200,
            'message' => 'Paket Cucian saved successfully.'
        ]);
    }

    public function editPaketCucian($id)
    {
        $paket_cucian = paket_cucian::find($id);
        return response()->json($paket_cucian);
    }

    public function updatePaketCucian(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'nama_paket' => 'required|unique:paket_cucians,nama_paket,' . $id,
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
        ]);
        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $paket_cucian = paket_cucian::find($id);
        $paket_cucian->nama_paket = $request->nama_paket;
        $paket_cucian->harga = $request->harga;
        $paket_cucian->deskripsi = $request->deskripsi;
        $paket_cucian->save();

        return response()->json([
            'status' => 200,
            'message' => 'Paket Cucian updated successfully.'
        ]);
    }

    public function deletePaketCucian($id)
    {
        $paket_cucian = paket_cucian::find($id);
        if ($paket_cucian) {
            $paket_cucian->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Paket Cucian deleted successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Paket Cucian not found.'
            ]);
        }
    }
}
