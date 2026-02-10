<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'user' => User::all(),
        ];
        return view('Admin.kelolaUser', compact('data'));
    }

    public function create()
    {
        return view('Admin.userCreate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
            'password' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('admin.kelola-user');
    }

    public function edit($id)
    {
        $data = [
            'user' => User::find($id),
        ];
        return view('Admin.userEdit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
            'password' => 'required',
        ]);

        User::find($id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('admin.kelola-user');
    }

    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('admin.kelola-user');
    }
}
