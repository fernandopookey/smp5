<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'User List',
            'users'     => User::all(),
            'content'   => 'admin/user/index'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'title'         => 'Add User',
            'content'       => 'admin/user/create'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'         => 'required',
            'role'              => 'required',
            'email'             => 'required|string|lowercase|email|max:255|unique:users,email',
            'password'          => 'required'
        ]);

        $data['password'] = Hash::make($request->password);

        User::create($data);
        Alert::success('Success!', 'User Created Successfully');
        return redirect()->route('admin.users.index');
    }

    public function edit(Request $request, $id)
    {
        $data = [
            'title'         => 'Edit User',
            'user'          => User::find($id),
            'content'       => 'admin/user/edit'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'full_name' => 'nullable',
            'role'      => 'nullable',
            'email'     => 'nullable|email',
            'password'  => 'nullable'
        ]);

        // 🔹 Cek apakah ada input password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            // 🔹 Jika kosong, hapus dari array supaya tidak menimpa password lama
            unset($data['password']);
        }

        $user->update($data);

        Alert::success('Success!', 'User updated successfully');
        return redirect()->route('admin.users.index');
    }
}
