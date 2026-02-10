<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Supplier;

class KategoriSupplierController extends Controller
{
    public function index()
    {
        $data = [
            'kategori' => Kategori::all(),
            'supplier' => Supplier::all(),
        ];
        return view('Admin.kategoriSupplier', compact('data'));
    }
}
