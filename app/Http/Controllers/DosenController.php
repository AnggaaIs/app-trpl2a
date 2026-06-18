<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Prodi;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::latest()->paginate(5);

        return view('admin.dosen.dosen', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create', ['prodis' => Prodi::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:dosens',
            'nama' => 'required',
            'email' => 'required|email|unique:dosens',
            'no_telp' => 'required',
            'prodi_id' => 'required|exists:prodis,id',
            'alamat' => 'required',
        ]);

        Dosen::create($validated);

        return redirect()->route('admin.dosen.index');
    }

    public function show(Dosen $dosen)
    {
        //
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', [
            'dosen' => $dosen,
            'prodis' => Prodi::all(),
        ]);
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:dosens,nik,'.$dosen->id,
            'nama' => 'required',
            'email' => 'required|email|unique:dosens,email,'.$dosen->id,
            'no_telp' => 'required',
            'prodi_id' => 'required|exists:prodis,id',
            'alamat' => 'required',
        ]);

        $dosen->update($validated);

        return redirect()->route('admin.dosen.index');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()->route('admin.dosen.index');
    }
}
