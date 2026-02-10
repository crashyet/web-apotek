<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index()
    {
        $data = [
            'transaksi' => Transaksi::all(),
        ];
        return view('Admin.laporan', compact('data'));
    }
}
