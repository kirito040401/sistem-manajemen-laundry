<?php

namespace App\Http\Controllers\authtication;

use App\Http\Controllers\Controller;
use App\Models\permission;
use App\Models\role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class rolecontroller extends Controller
{
    //
    public function showRole()
    {
        $permissions = Permission::orderBy('nama_permission')
            ->get()
            ->groupBy(function ($item) {
                return explode('.', $item->nama_permission)[0];
            });

        return view(
            'authtication.permission.show-all',
            compact('permissions')
        );
    }

    /**
     * ==========================================================
     * DATATABLE ROLE
     * ==========================================================
     */
    public function getRole()
    {
        $role = Role::with('permissions')->select('*');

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
        return DataTables::eloquent($role)

            ->addIndexColumn()

            ->addColumn('permission', function ($row) {

                if ($row->permissions->isEmpty()) {

                    return '
                <span class="badge badge-secondary px-3 py-2">
                    Tidak Ada Permission
                </span>';
                }

                // ===========================================================
                // WARNA MODUL
                // ===========================================================

                $moduleColor = [

                    'login'           => '#2563EB',
                    'dashboard'       => '#0891B2',
                    'pelanggan'       => '#16A34A',
                    'paket-cucian'    => '#F59E0B',
                    'list-pakaian'    => '#6366F1',
                    'cucian'          => '#DC2626',
                    'pesanan-plus'    => '#9333EA',
                    'transaksi'       => '#0F766E',
                    'pegawai'         => '#059669',
                    'cabang'          => '#EA580C',
                    'profile'         => '#0284C7',
                    'role'            => '#E11D48',

                ];

                // ===========================================================
                // WARNA AKSI
                // ===========================================================

                $actionColor = [

                    'show-all'        => '#22C55E',
                    'get'             => '#06B6D4',
                    'generate'        => '#8B5CF6',
                    'simpan'          => '#2563EB',
                    'edit'            => '#F59E0B',
                    'update'          => '#475569',
                    'delete'          => '#EF4444',
                    'bayar'           => '#10B981',

                    'login'           => '#2563EB',
                    'logout'          => '#EF4444',
                    'dashboard'       => '#0EA5E9',
                    'reload-captcha' => '#8B5CF6',
                    'auth-login'      => '#06B6D4',

                ];

                $groups = $row->permissions

                    ->sortBy('nama_permission')

                    ->groupBy(function ($item) {

                        return explode('.', $item->nama_permission)[0];
                    });

                $html = '

            <div style="
                width:100%;
                border:1px solid #E5E7EB;
                border-radius:12px;
                overflow:hidden;
                background:#fff;
            ">';

                foreach ($groups as $group => $items) {

                    $color = $moduleColor[$group] ?? '#64748B';

                    $html .= '

                <div style="
                    display:flex;
                    align-items:flex-start;
                    border-bottom:1px solid #F1F5F9;
                    padding:10px 15px;
                ">

                    <div style="
                        width:170px;
                        flex-shrink:0;
                    ">

                        <span style="
                            display:inline-block;
                            width:150px;
                            text-align:center;
                            background:' . $color . ';
                            color:white;
                            padding:8px 10px;
                            border-radius:20px;
                            font-size:12px;
                            font-weight:700;
                            letter-spacing:.5px;
                            text-transform:uppercase;
                        ">

                            ' . str_replace('-', ' ', $group) . '

                        </span>

                    </div>

                    <div style="
                        flex:1;
                        line-height:32px;
                    ">';

                    foreach ($items as $permission) {

                        if (str_contains($permission->nama_permission, '.')) {

                            $action = explode('.', $permission->nama_permission)[1];
                        } else {

                            $action = $permission->nama_permission;
                        }

                        $badge = $actionColor[$action] ?? '#64748B';

                        $html .= '

                    <span style="
                        display:inline-block;
                        margin:3px;
                        background:' . $badge . ';
                        color:#fff;
                        padding:4px 10px;
                        border-radius:15px;
                        font-size:11px;
                        font-weight:600;
                        transition:.2s;
                    ">

                        ' . strtoupper($action) . '

                    </span>';
                    }

                    $html .= '

                    </div>

                </div>';
                }

                $html .= '

            </div>';

                return $html;
            })

            ->addColumn('action', function ($row) use ($permissionNames) {

                $btn = '';

                if (in_array('role.update', $permissionNames)) {

                    $btn .= '
                <button
                    class="btn btn-warning btn-sm editRole"
                    data-id="' . $row->id . '"
                    title="Edit">

                    <i class="fa fa-edit"></i>

                </button>';
                }

                if (in_array('role.delete', $permissionNames)) {
                    $btn .= '
                <button
                    class="btn btn-danger btn-sm deleteRole"
                    data-id="' . $row->id . '"
                    title="Delete">
                    <i class="fa fa-trash"></i>
                </button>';
                }

                if ($btn === '') {
                    return '<span class="text-muted">No Actions Available</span>';
                }

                return $btn;
            })

            ->rawColumns([
                'permission',
                'action'
            ])

            ->make(true);
    }

    /**
     * ==========================================================
     * SIMPAN ROLE
     * ==========================================================
     */
    public function simpanRole(Request $request)
    {
        $request->validate([
            'nama_role'   => 'required|string|max:100|unique:roles,nama_role',
            'permissions' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {

            $role = Role::create([
                'nama_role' => $request->nama_role,
            ]);

            if ($request->filled('permissions')) {

                foreach ($request->permissions as $permissionId) {

                    DB::table('role_permission')->insert([
                        'id'            => (string) Str::uuid(),
                        'role_id'       => $role->id,
                        'permission_id' => $permissionId,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Role berhasil disimpan.'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ==========================================================
     * EDIT ROLE
     * ==========================================================
     */
    public function editRole($id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        return response()->json([
            'role' => $role,
            'permissions' => $role->permissions
                ->pluck('id')
                ->values()
        ]);
    }

    // sample
    // public function editRole($id)
    // {
    //     $role = Role::with('permissions')->findOrFail($id);

    //     return response()->json([
    //         'role' => $role,
    //         'permissions' => $role->permissions
    //             ->pluck('id')
    //             ->values()
    //     ]);
    // }
    /**
     * ==========================================================
     * UPDATE ROLE
     * ==========================================================
     */
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'nama_role'   => 'required|string|max:100|unique:roles,nama_role,' . $id,
            'permissions' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {

            $role = Role::findOrFail($id);

            $role->update([
                'nama_role' => $request->nama_role,
            ]);

            DB::table('role_permission')
                ->where('role_id', $role->id)
                ->delete();

            if ($request->filled('permissions')) {

                foreach ($request->permissions as $permissionId) {

                    DB::table('role_permission')->insert([
                        'id'            => (string) Str::uuid(),
                        'role_id'       => $role->id,
                        'permission_id' => $permissionId,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Role berhasil diupdate.'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ==========================================================
     * DELETE ROLE
     * ==========================================================
     */
    public function deleteRole($id)
    {
        DB::beginTransaction();

        try {

            $role = Role::findOrFail($id);

            // Hapus relasi role_permission
            $role->permissions()->detach();

            // Hapus role
            $role->delete();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Role berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
