<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use App\Models\role;
use App\Models\cabanglandry;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class usercontroller extends Controller
{
    //
    public function showUser()
    {
        $roleUser = role::orderBy('nama_role')->get();
        $cabangLaundry = cabanglandry::orderBy('nama_cabang')->get();
        $role = role::all();

        return view('form.user.show-all', compact('role', 'cabangLaundry', 'roleUser'));
    }
    public function getUser()
    {
        $users = User::with('cabanglandry', 'role')
            ->orderBy('created_at', 'asc')
            ->get();

        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();

        $permissionNames = [];

        if ($authUser) {
            $permissionNames = DB::table('role_permission')
                ->join('permissions', 'permissions.id', '=', 'role_permission.permission_id')
                ->where('role_permission.role_id', $authUser->role_id)
                ->pluck('permissions.nama_permission')
                ->toArray();
        }

        return DataTables::of($users)
            ->addIndexColumn()

            ->editColumn('cabangLandry_id', function ($user) {
                return $user->cabanglandry->nama_cabang ?? 'No Cabang';
            })

            ->editColumn('role_id', function ($user) {
                return $user->role->nama_role ?? 'No Role';
            })

            ->editColumn('photo_user', function ($user) {
                if (
                    $user->photo_user &&
                    Storage::disk('public')->exists($user->photo_user)
                ) {
                    return '<img src="' . asset('storage/' . $user->photo_user) . '" class="img-thumbnail" width="100" height="100">';
                }

                return '<img src="' . asset('backend/src/images/user.png') . '" class="img-thumbnail" width="100" height="100">';
            })

            ->editColumn('level', function ($user) {
                if ($user->level == 1) {
                    return 'Pegawai';
                } elseif ($user->level == 2) {
                    return 'Admin';
                }

                return 'Super Admin';
            })

            ->addColumn('action', function ($user) use ($permissionNames) {

                if ($user->level == 0) {
                    return '<span class="badge badge-secondary">Tidak Ada Action</span>';
                }

                $btn = '';

                if (in_array('pegawai.update', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)"
                            data-id="' . $user->id . '"
                            class="btn btn-primary btn-sm edit-pegawai">
                            Edit
                        </a> ';
                }

                if (in_array('pegawai.delete', $permissionNames)) {
                    $btn .= '<a href="javascript:void(0)"
                            data-id="' . $user->id . '"
                            class="btn btn-danger btn-sm delete-pegawai">
                            Delete
                        </a>';
                }

                if ($btn == '') {
                    $btn = '<span class="text-muted">No Actions Available</span>';
                }
                return $btn;
            })

            ->rawColumns(['action', 'photo_user'])
            ->make(true);
    }

    public function simpanUser(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'username' => 'required|unique:pegawais',
            'email' => 'required|email|unique:pegawais',
            'name' => 'required',
            'password' => 'required',
            'photo_user' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $user = new User();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->name = $request->name;
        $user->password = bcrypt($request->password);
        $user->level = $request->level;
        $user->role_id = $request->role_id ?? null;
        $user->cabanglandry_id = $request->cabanglandry_id;

        if ($request->hasFile('photo_user')) {

            $filename = time() . '.' . $request->photo_user->extension();

            $path = $request->file('photo_user')
                ->storeAs('user', $filename, 'public');

            $user->photo_user = $path;
        }

        $user->save();

        return response()->json([
            'status' => 200,
            'message' => 'Data Berhasil Disimpan'
        ]);
    }
    public function editUser($id)
    {
        $cabangLaundry = cabanglandry::pluck('id', 'nama_cabang');
        $roleUser = role::pluck('id', 'nama_role');
        $user = User::find($id);

        if (!$user) {
            return response()->json([], 404);
        }

        return response()->json([
            'id'       => $user->id,
            'username' => $user->username,
            'email'    => $user->email,
            'name'     => $user->name,
            'level'    => $user->level,
            'role_id'  => $user->role_id,
            'cabanglandry_id' => $user->cabanglandry_id,
            'cabangLaundry' => $cabangLaundry,
            'roleUser' => $roleUser,
        ]);
    }

    public function updateUser(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'username' => 'required',
            'email' => 'required|email',
            'name' => 'required',
            'password' => 'nullable',
            'level' => 'required',
            'photo_user' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()]);
        }

        $user = User::findOrFail($id);

        $user->username = $request->username;
        $user->email = $request->email;
        $user->name = $request->name;
        $user->level = $request->level;
        $user->role_id = $request->role_id ?? null;
        $user->cabanglandry_id = $request->cabanglandry_id;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        if ($request->hasFile('photo_user')) {

            // hapus foto lama
            if ($user->photo_user && Storage::disk('public')->exists($user->photo_user)) {
                Storage::disk('public')->delete($user->photo_user);
            }

            $filename = time() . '.' . $request->photo_user->extension();

            $path = $request->file('photo_user')
                ->storeAs('user', $filename, 'public');

            $user->photo_user = $path;
        }

        $user->save();

        return response()->json([
            'status' => 200,
            'message' => 'Data Berhasil Diupdate'
        ]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->photo_user && Storage::disk('public')->exists($user->photo_user)) {
            Storage::disk('public')->delete($user->photo_user);
        }

        $user->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Data Berhasil Dihapus'
        ]);
    }
}
