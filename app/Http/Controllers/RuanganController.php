<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ruangans = Ruangan::latest()->paginate(5);
        return view('ruangan.ruangan', compact('ruangans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ruangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode_ruangan' => 'required|unique:ruangans',
            'nama_ruangan' => 'required',
            'gedung' => 'required',
            'lantai' => 'required',
            'kapasitas' => 'required',
            'keterangan' => 'required',
        ]);

        Ruangan::create($validatedData);

        return redirect('/ruangan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ruangan $ruangan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        return view('ruangan.edit', [
            'ruangan' => Ruangan::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ruangan $ruangan)
    {
        $validatedData = $request->validate([
            'kode_ruangan' => 'required|unique:ruangans,kode_ruangan,' . $ruangan->id,
            'nama_ruangan' => 'required',
            'gedung' => 'required',
            'lantai' => 'required',
            'kapasitas' => 'required',
            'keterangan' => 'required',
        ]);

        $ruangan->update($validatedData);

        return redirect('/ruangan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        Ruangan::destroy($id);

        return redirect('/ruangan');
    }
}
