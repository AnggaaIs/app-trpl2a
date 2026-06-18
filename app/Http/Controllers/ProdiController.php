<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = Prodi::latest()->paginate(5);

        return view('admin.prodi.prodi', compact('prodis'));
    }

    public function create()
    {
        return view('admin.prodi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_prodi' => ['required'],
            'jenjang_studi' => ['required'],
            'keterangan' => ['required'],
        ]);

        Prodi::create($validated);

        return redirect()->route('admin.prodi.index');
    }

    public function show(Prodi $prodi)
    {
        //
    }

    public function edit(Prodi $prodi)
    {
        return view('admin.prodi.edit', compact('prodi'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'nama_prodi' => ['required'],
            'jenjang_studi' => ['required'],
            'keterangan' => ['required'],
        ]);

        $prodi->update($validated);

        return redirect()->route('admin.prodi.index');
    }

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();

        return redirect()->route('admin.prodi.index');
    }
}
