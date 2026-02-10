<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Log;

class ActivityController extends Controller
{
    public function index()
    {
        $data = [
            'log' => Log::all(),
        ];
        return view('Admin.logActivity', compact('data'));
    }
}
