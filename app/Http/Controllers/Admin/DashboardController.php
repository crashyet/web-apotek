<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\Kategori;
class DashboardController extends Controller
{
    public function dashboard()
    {
        $data = [
            'total_jenis' => Kategori::count(),
            'total_obat' => Obat::count(),
            'total_transaksi' => Transaksi::count(),
            'total_omset' => Transaksi::sum('total_bayar'),
        ];
        return view('Admin.dashboard', compact('data'));
    }
}
