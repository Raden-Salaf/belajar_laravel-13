<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('id', 'asc')->get();
        $title = 'Manajemen Role';

        return view('role.index', compact('roles', 'title'));
    }

    public function create()
    {
        $title = 'Buat Role Baru';

        return view('role.create', compact('$title'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'is_active' => 'required',
        ]);
        Role::create($request->all());
        Alert::succes('Berhasil', 'Role berhasil dibuat');

        return redirect()->to('role')->with('succes', 'Done bolooo');
    }

    public function show()
    {
        //
    }

    public function edit() {}
}
