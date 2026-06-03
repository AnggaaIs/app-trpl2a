<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosens = Dosen::latest()->paginate(5);
        return view('dosen.dosen', compact('dosens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dosen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nik' => 'required|unique:dosens',
            'nama' => 'required',
            'email' => 'required|email|unique:dosens',
            'no_telp' => 'required',
            'prodi' => 'required',
            'alamat' => 'required',
        ]);

        Dosen::create($validatedData);

        return redirect('/dosen');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dosen $dosen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        return view('dosen.edit', [
            'dosen' => Dosen::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $validatedData = $request->validate([
            'nik' => 'required|unique:dosens,nik,' . $dosen->id,
            'nama' => 'required',
            'email' => 'required|email|unique:dosens,email,' . $dosen->id,
            'no_telp' => 'required',
            'prodi' => 'required',
            'alamat' => 'required',
        ]);

        Dosen::where('id', $dosen->id)->update($validatedData);

        return redirect('/dosen');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        Dosen::destroy($id);
        return redirect('/dosen');
    }
}
