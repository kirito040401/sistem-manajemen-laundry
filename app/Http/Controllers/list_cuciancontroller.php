<?php

namespace App\Http\Controllers;

use App\Models\list_cucian;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class list_cuciancontroller extends Controller
{
    //
    public function showListPakaian()
    {
        return view('form.list-pakaian.show-all');
    }
    public function getListCucian()
    {
        $list = list_cucian::orderBy('created_at', 'asc')->get();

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
        return DataTables::of($list)
            ->addIndexColumn()
            ->addColumn('action', function ($list) use ($permissionNames) {
                $btn = '';

                if (in_array('list-pakaian.update', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)" data-id="' . $list->id . '" class="btn btn-primary btn-sm edit-list-pakaian">Edit</a> ';
                }

                if (in_array('list-pakaian.delete', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)" data-id="' . $list->id . '" class="btn btn-danger btn-sm delete-list-pakaian">Delete</a>';
                }
                if($btn == '') {
                    $btn = '<span class="text-muted">No Actions Available</span>';
                }

                return $btn;
            })
            ->rawColumns(['action', 'harga_pesanan'])
            ->make(true);
    }

    public function simpanListCucian(Request $request)
    {
        $validate = Validator::make(request()->all(), [
            'kode_cucian' => 'required|unique:list_cucians',
            'nama_list' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $list = new list_cucian();
        $list->kode_cucian = $request->kode_cucian;
        $list->nama_list = $request->nama_list;
        $list->save();

        return response()->json([
            'status' => 200,
            'message' => 'List cucian saved successfully.'
        ]);
    }

    public function editList($id)
    {
        $list = list_cucian::find($id);
        return response()->json($list);
    }

    public function updateListCucian(Request $request, $id)
    {
        $validate = Validator::make(request()->all(), [
            'kode_cucian' => 'required|unique:list_cucians,kode_cucian,' . $id,
            'nama_list' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $list = list_cucian::find($id);
        $list->kode_cucian = $request->kode_cucian;
        $list->nama_list = $request->nama_list;
        $list->save();

        return response()->json([
            'status' => 200,
            'message' => 'List cucian updated successfully.'
        ]);
    }

    public function deleteList($id)
    {
        $list = list_cucian::find($id);
        if ($list) {
            $list->delete();
            return response()->json([
                'status' => 200,
                'message' => 'List cucian deleted successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'List cucian not found.'
            ]);
        }
    }
}
