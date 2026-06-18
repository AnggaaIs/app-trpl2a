<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliahs = Matakuliah::latest()->paginate(5);

        return view('admin.matakuliah.matakuliah', compact('matakuliahs'));
    }

    public function create()
    {
        return view('admin.matakuliah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_matakuliah' => 'required|unique:matakuliahs',
            'nama_matakuliah' => 'required',
            'semester' => 'required|integer',
            'jenis_matakuliah' => 'required',
            'sks' => 'required|integer',
            'jam' => 'required|integer',
            'keterangan' => 'required',
        ]);

        Matakuliah::create($validated);

        return redirect()->route('admin.matakuliah.index');
    }

    public function show(Matakuliah $matakuliah)
    {
        //
    }

    public function edit(Matakuliah $matakuliah)
    {
        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $validated = $request->validate([
            'kode_matakuliah' => 'required|unique:matakuliahs,kode_matakuliah,'.$matakuliah->id,
            'nama_matakuliah' => 'required',
            'semester' => 'required|integer',
            'jenis_matakuliah' => 'required',
            'sks' => 'required|integer',
            'jam' => 'required|integer',
            'keterangan' => 'required',
        ]);

        $matakuliah->update($validated);

        return redirect()->route('admin.matakuliah.index');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();

        return redirect()->route('admin.matakuliah.index');
    }
}
