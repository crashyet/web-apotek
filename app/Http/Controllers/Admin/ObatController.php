<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $data = [
            'obat' => Obat::all(),
        ];
        return view('Admin.kelolaObat', compact('data'));
    }
}
