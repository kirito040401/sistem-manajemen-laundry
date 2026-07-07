<?php

namespace Database\Seeders;

use App\Models\cabanglandry;
use App\Models\list_cucian;
use App\Models\paket_cucian;
use App\Models\pesanan_plus;
use App\Models\User;
use App\Models\role;
use App\Models\permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::beginTransaction();

        try {

            /*
        |--------------------------------------------------------------------------
        | PERMISSION
        |--------------------------------------------------------------------------
        */

            $permissions = [

                // =========================
                // AUTH
                // =========================
                // 'login',
                // 'auth-login',
                // 'reload-captcha',
                // 'logout',

                // =========================
                // DASHBOARD
                // =========================
                // 'dashboard',

                // =========================
                // PELANGGAN
                // =========================
                'pelanggan.show-all',
                // 'pelanggan.get',
                // 'pelanggan.generate',
                'pelanggan.simpan',
                // 'pelanggan.edit',
                'pelanggan.update',
                'pelanggan.delete',

                // =========================
                // PAKET CUCIAN
                // =========================
                'paket-cucian.show-all',
                // 'paket-cucian.get',
                'paket-cucian.simpan',
                // 'paket-cucian.edit',
                'paket-cucian.update',
                'paket-cucian.delete',

                // =========================
                // LIST PAKAIAN
                // =========================
                'list-pakaian.show-all',
                // 'list-pakaian.get',
                'list-pakaian.simpan',
                // 'list-pakaian.edit',
                'list-pakaian.update',
                'list-pakaian.delete',

                // =========================
                // CUCIAN
                // =========================
                'cucian.show-all',
                // 'cucian.get',
                'cucian.simpan',
                // 'cucian.edit',
                'cucian.update',
                'cucian.delete',
                'cucian.bayar',

                // =========================
                // PESANAN PLUS
                // =========================
                'pesanan-plus.show-all',
                // 'pesanan-plus.get',
                'pesanan-plus.simpan',
                // 'pesanan-plus.edit',
                'pesanan-plus.update',
                'pesanan-plus.delete',

                // =========================
                // TRANSAKSI
                // =========================
                'transaksi.show-all',
                // 'transaksi.get',
                'transaksi.simpan',
                // 'transaksi.edit',
                'transaksi.update',
                'transaksi.delete',

                // =========================
                // PEGAWAI
                // =========================
                'pegawai.show-all',
                // 'pegawai.get',
                'pegawai.simpan',
                // 'pegawai.edit',
                'pegawai.update',
                'pegawai.delete',

                // =========================
                // CABANG
                // =========================
                'cabang.show-all',
                // 'cabang.get',
                'cabang.simpan',
                // 'cabang.edit',
                'cabang.update',
                'cabang.delete',

                // =========================
                // ROLE
                // =========================
                'role.show-all',
                // 'role.get',
                'role.simpan',
                // 'role.edit',
                'role.update',
                'role.delete',

                // =========================
                // SIDEBAR
                // =========================

                'sidebar.dashboard',
                'sidebar.pelanggan',
                'sidebar.list-pakaian',
                'sidebar.paket-cucian',
                'sidebar.pesanan-plus',
                'sidebar.cabang',
                'sidebar.cucian',
                'sidebar.transaksi',
                'sidebar.pegawai',
                'sidebar.peran',
                'sidebar.setting',
                'sidebar.report-harian',
                'sidebar.report-bulanan',
                'sidebar.report-tahunan',

                //halaman

                'halaman.master',
                'halaman.cucian',
                'halaman.keuangan',
                'halaman.user',
                'halaman.laporan',
            ];

            foreach ($permissions as $permission) {

                permission::updateOrCreate(
                    [
                        'nama_permission' => $permission
                    ],
                    []
                );
            }

            /*
        |--------------------------------------------------------------------------
        | CABANG
        |--------------------------------------------------------------------------
        */

            $cabangA = cabanglandry::updateOrCreate(
                ['kode_cabang' => 'CBG001'],
                [
                    'nama_cabang'   => 'Cabang A',
                    'alamat_cabang' => 'Jl. Contoh Alamat No.123',
                    'telp_cabang'   => '081234567890',
                    'photo_cabang'  => 'default.png',
                ]
            );

            $cabangB = cabanglandry::updateOrCreate(
                ['kode_cabang' => 'CBG002'],
                [
                    'nama_cabang'   => 'Cabang B',
                    'alamat_cabang' => 'Jl. Contoh Alamat No.456',
                    'telp_cabang'   => '081987654321',
                    'photo_cabang'  => 'default.png',
                ]
            );

            $cabangC = cabanglandry::updateOrCreate(
                ['kode_cabang' => 'CBG003'],
                [
                    'nama_cabang'   => 'Cabang C',
                    'alamat_cabang' => 'Jl. Contoh Alamat No.789',
                    'telp_cabang'   => '081555555555',
                    'photo_cabang'  => 'default.png',
                ]
            );

            $cabangD = cabanglandry::updateOrCreate(
                ['kode_cabang' => 'CBG004'],
                [
                    'nama_cabang'   => 'Cabang D',
                    'alamat_cabang' => 'Jl. Contoh Alamat No.321',
                    'telp_cabang'   => '081666666666',
                    'photo_cabang'  => 'default.png',
                ]
            );

            $cabangE = cabanglandry::updateOrCreate(
                ['kode_cabang' => 'CBG005'],
                [
                    'nama_cabang'   => 'Cabang E',
                    'alamat_cabang' => 'Jl. Contoh Alamat No.654',
                    'telp_cabang'   => '081777777777',
                    'photo_cabang'  => 'default.png',
                ]
            );

            /*
        |--------------------------------------------------------------------------
        | ROLE
        |--------------------------------------------------------------------------
        */

            $superadmin = Role::updateOrCreate(
                ['nama_role' => 'Super Admin'],
                []
            );

            $admin = Role::updateOrCreate(
                ['nama_role' => 'Admin'],
                []
            );

            $pegawai = Role::updateOrCreate(
                ['nama_role' => 'Pegawai'],
                []
            );

            /*
        |--------------------------------------------------------------------------
        | ROLE PERMISSION
        |--------------------------------------------------------------------------
        */

            $allPermissions = Permission::pluck('id', 'nama_permission');

            // =========================
            // SUPER ADMIN = SEMUA
            // =========================

            foreach ($allPermissions as $permissionId) {

                $exists = DB::table('role_permission')
                    ->where('role_id', $superadmin->id)
                    ->where('permission_id', $permissionId)
                    ->exists();

                if (!$exists) {

                    DB::table('role_permission')->insert([
                        'id'            => (string) Str::uuid(),
                        'role_id'       => $superadmin->id,
                        'permission_id' => $permissionId,
                    ]);
                }
            }

            // =========================
            // ADMIN
            // =========================

            $adminPermission = $allPermissions->filter(function ($id, $name) {

                return !in_array($name, [

                    'pegawai.delete',
                    'role.delete',

                ]);
            });

            foreach ($adminPermission as $permissionId) {

                $exists = DB::table('role_permission')
                    ->where('role_id', $admin->id)
                    ->where('permission_id', $permissionId)
                    ->exists();

                if (!$exists) {

                    DB::table('role_permission')->insert([
                        'id'            => (string) Str::uuid(),
                        'role_id'       => $admin->id,
                        'permission_id' => $permissionId,
                    ]);
                }
            }

            // =========================
            // PEGAWAI
            // =========================

            $pegawaiPermission = [

                'dashboard',

                'pelanggan.show-all',
                'pelanggan.get',
                'pelanggan.generate',
                'pelanggan.simpan',
                'pelanggan.edit',
                'pelanggan.update',

                'paket-cucian.show-all',
                'paket-cucian.get',

                'list-pakaian.show-all',
                'list-pakaian.get',

                'cucian.show-all',
                'cucian.get',
                'cucian.simpan',
                'cucian.edit',
                'cucian.update',
                'cucian.bayar',

                'pesanan-plus.show-all',
                'pesanan-plus.get',
                'pesanan-plus.simpan',

                'transaksi.show-all',
                'transaksi.get',

                'profile.show-all',
                'profile.update',

            ];

            foreach ($pegawaiPermission as $permissionName) {

                if (isset($allPermissions[$permissionName])) {

                    $permissionId = $allPermissions[$permissionName];

                    $exists = DB::table('role_permission')
                        ->where('role_id', $pegawai->id)
                        ->where('permission_id', $permissionId)
                        ->exists();

                    if (!$exists) {

                        DB::table('role_permission')->insert([
                            'id'            => (string) Str::uuid(),
                            'role_id'       => $pegawai->id,
                            'permission_id' => $permissionId,
                        ]);
                    }
                }
            }

            /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        */

            User::updateOrCreate(

                [
                    'username' => 'superadmin'
                ],

                [
                    'name'            => 'Super Admin',
                    'email'           => 'superadmin@laundry.com',
                    'password'        => Hash::make('password'),
                    'photo_user'      => null,
                    'level'           => 0,
                    'role_id'         => $superadmin->id,
                    // 'cabanglandry_id' => $cabangA->id,
                ]

            );

            User::updateOrCreate(

                [
                    'username' => 'admin'
                ],

                [
                    'name'            => 'Admin',
                    'email'           => 'admin@laundry.com',
                    'password'        => Hash::make('password'),
                    'photo_user'      => null,
                    'level'           => 2,
                    'role_id'         => $admin->id,
                    // 'cabanglandry_id' => $cabangA->id,
                ]

            );

            User::updateOrCreate(

                [
                    'username' => 'pegawai'
                ],

                [
                    'name'            => 'Pegawai',
                    'email'           => 'pegawai@laundry.com',
                    'password'        => Hash::make('password'),
                    'photo_user'      => null,
                    'level'           => 1,
                    'role_id'         => $pegawai->id,
                    'cabanglandry_id' => $cabangA->id,
                ]

            );

            DB::commit();
        } catch (\Throwable $e) {

            DB::rollBack();

            throw $e;
        }

        /*
        |--------------------------------------------------------------------------
        | Paket Cucian
        |--------------------------------------------------------------------------
        */

        paket_cucian::create([
            'nama_paket' => 'Paket A',
            'harga'      => 10000,
            'deskripsi'  => 'Paket A',
        ]);

        paket_cucian::create([
            'nama_paket' => 'Paket B',
            'harga'      => 15000,
            'deskripsi'  => 'Paket B',
        ]);

        paket_cucian::create([
            'nama_paket' => 'Paket C',
            'harga'      => 20000,
            'deskripsi'  => 'Paket C',
        ]);

        /*
        |--------------------------------------------------------------------------
        | List Cucian
        |--------------------------------------------------------------------------
        */

        list_cucian::create([
            'kode_cucian' => 'LCN001',
            'nama_list'   => 'Kemeja',
        ]);

        list_cucian::create([
            'kode_cucian' => 'LCN002',
            'nama_list'   => 'Kaos',
        ]);

        list_cucian::create([
            'kode_cucian' => 'LCN003',
            'nama_list'   => 'Celana',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pesanan Plus
        |--------------------------------------------------------------------------
        */

        pesanan_plus::create([
            'kode_pesanan_plus'  => 'PSN001',
            'nama_pesanan_plus'  => 'Sabun Cuci',
            'harga_pesanan_plus' => 3000,
        ]);

        pesanan_plus::create([
            'kode_pesanan_plus'  => 'PSN002',
            'nama_pesanan_plus'  => 'Pewangi',
            'harga_pesanan_plus' => 5000,
        ]);

        pesanan_plus::create([
            'kode_pesanan_plus'  => 'PSN003',
            'nama_pesanan_plus'  => 'Plastik',
            'harga_pesanan_plus' => 4000,
        ]);
    }
}
