<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $mahasiswas = Mahasiswa::latest()->paginate(5);

        return view('admin.mahasiswa.mahasiswa', compact('mahasiswas'));
    }

    public function create(): View
    {
        return view('admin.mahasiswa.create', ['prodis' => Prodi::all()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:10', 'unique:mahasiswas,nim'],
            'nama' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'prodi_id' => ['required', 'exists:prodis,id'],
            'ipk' => ['required', 'numeric', 'between:2.0,4.0'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('admin.mahasiswa.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('admin.mahasiswa.edit', [
            'mahasiswa' => $mahasiswa,
            'prodis' => Prodi::all(),
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:10', 'unique:mahasiswas,nim,'.$mahasiswa->id],
            'nama' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'ipk' => ['required', 'numeric', 'between:2.0,4.0'],
            'prodi_id' => ['required', 'exists:prodis,id'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('admin.mahasiswa.index');
    }

    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->delete();

        return redirect()->route('admin.mahasiswa.index');
    }
}
