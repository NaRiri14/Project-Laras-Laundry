<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pengeluaran;
use App\Models\Outlet;

class DashboardController extends Controller
{
    public function index()
    {
        // Total semua cabang
        $totalOmzet = Transaksi::sum('total_bayar');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $labaBersih = $totalOmzet - $totalPengeluaran;

        // Data per cabang (exclude owner)
        $cabangList = [];
        $labaPerCabang = [];

        $outlets = Outlet::where('nama_cabang', 'not like', '%Owner%')->orderBy('id_outlet')->get();

        foreach ($outlets as $outlet) {
            $omzet = Transaksi::where('id_outlet', $outlet->id_outlet)->sum('total_bayar');
            $pengeluaran = Pengeluaran::where('id_outlet', $outlet->id_outlet)->sum('jumlah');
            $cabangList[] = $outlet->nama_cabang;
            $labaPerCabang[] = $omzet - $pengeluaran;
        }

        return view('owner.dashboard', compact(
            'totalOmzet',
            'totalPengeluaran',
            'labaBersih',
            'cabangList',
            'labaPerCabang'
        ));
    }
}
