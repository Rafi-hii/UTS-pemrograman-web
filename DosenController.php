<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dosen',
            'dosens' => Dosen::orderByDesc('id')->get(),
        ];
        return view('admin/dosen/index', $data);
    }

    public function create()
    {
        return view('admin/dosen/create', ['title' => 'Tambah Dosen']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'prodi' => 'required|string|max:255',
            'kls' => 'required|string|max:255',
            'smstr' => 'required|string|max:255',
            'dari' => 'required|date',
            'sampai' => 'required|date|after_or_equal:dari',
            'ruang' => 'required|string|max:255',
        ]);

        Dosen::create($request->only(['prodi', 'kls', 'smstr', 'dari', 'sampai', 'ruang']));

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin/dosen/edit', [
            'title' => 'Edit Dosen',
            'dosen' => $dosen,
        ]);
    }

    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'prodi' => 'required|string|max:255',
            'kls' => 'required|string|max:255',
            'smstr' => 'required|string|max:255',
            'dari' => 'required|date',
            'sampai' => 'required|date|after_or_equal:dari',
            'ruang' => 'required|string|max:255',
        ]);

        $dosen->update($request->only(['prodi', 'kls', 'smstr', 'dari', 'sampai', 'ruang']));

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diupdate');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus');
    }
}

