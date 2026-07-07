<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelanggan;
use App\Models\cucian;
use App\Models\transaksi;
use App\Models\paket_cucian;
use App\Models\list_cucian;
use App\Models\pesanan_plus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class dashboardcontroller extends Controller
{
    //
    public function index()
    {
        if (Auth::user()->level == 0) {

            // =========================
            // SUPER ADMIN
            // =========================
            $totalPelanggan = pelanggan::count();

            $totalCucian = cucian::count();

            $cucianProses = cucian::where('status', 'proses')->count();

            $cucianSelesai = cucian::where('status', 'selesai')->count();

            $totalTransaksi = transaksi::count();

            $totalPendapatan = transaksi::sum('total_bayar');

            $transaksiTerbaru = transaksi::with('cucian.pelanggan')
                ->latest()
                ->take(10)
                ->get();

            // Grafik Harian
            $transaksiHarian = transaksi::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_bayar) as nominal')
            )
                ->whereDate('created_at', '>=', Carbon::now()->subDays(6))
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get();

            // Grafik Bulanan
            $transaksiBulanan = transaksi::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('SUM(total_bayar) as nominal')
            )
                ->whereYear('created_at', now()->year)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get();
        } else {

            // =========================
            // ADMIN / KASIR
            // =========================
            $pegawaiId = Auth::id();

            $totalPelanggan = pelanggan::where('created_by', $pegawaiId)->count();

            $totalCucian = cucian::where('created_by', $pegawaiId)->count();

            $cucianProses = cucian::where('created_by', $pegawaiId)
                ->where('status', 'proses')
                ->count();

            $cucianSelesai = cucian::where('created_by', $pegawaiId)
                ->where('status', 'selesai')
                ->count();

            $totalTransaksi = transaksi::where('created_by', $pegawaiId)
                ->count();

            $totalPendapatan = transaksi::where('created_by', $pegawaiId)
                ->sum('total_bayar');

            // Transaksi Terbaru
            $transaksiTerbaru = transaksi::with('cucian.pelanggan')
                ->where('created_by', $pegawaiId)
                ->latest()
                ->take(10)
                ->get();

            // Grafik Harian
            $transaksiHarian = transaksi::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_bayar) as nominal')
            )
                ->where('created_by', $pegawaiId)
                ->whereDate('created_at', '>=', Carbon::now()->subDays(6))
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get();

            // Grafik Bulanan
            $transaksiBulanan = transaksi::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('SUM(total_bayar) as nominal')
            )
                ->where('created_by', $pegawaiId)
                ->whereYear('created_at', now()->year)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get();
        }

        return view('form.dashboard', compact(
            'totalPelanggan',
            'totalCucian',
            'cucianProses',
            'cucianSelesai',
            'totalTransaksi',
            'totalPendapatan',
            'transaksiTerbaru',
            'transaksiHarian',
            'transaksiBulanan'
        ));
    }
}
