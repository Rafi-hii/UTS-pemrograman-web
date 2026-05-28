<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'User',
            'users' => User::with('dosen')->orderByDesc('id')->get(),
            'dosens' => Dosen::orderByDesc('id')->get(),
        ];
        return view('admin/user/index', $data);
    }

    public function create()
    {
        return view('admin/user/create', [
            'title' => 'Tambah User',
            'dosens' => Dosen::orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'dosen_id' => 'required|exists:dosens,id',
        ], [
            'dosen_id.required' => 'Dosen harus dipilih',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'dosen_id' => $request->dosen_id,
        ]);

        return redirect()->route('user.index')->with('success', 'Data user berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('admin/user/edit', [
            'title' => 'Edit User',
            'user' => $user,
            'dosens' => Dosen::orderByDesc('id')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'dosen_id' => 'required|exists:dosens,id',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:8|confirmed';
        }

        $request->validate($rules, [
            'dosen_id.required' => 'Dosen harus dipilih',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'dosen_id' => $request->dosen_id,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        $user->update($updateData);

        return redirect()->route('user.index')->with('success', 'Data user berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('user.index')->with('success', 'Data user berhasil dihapus');
    }
}

