@extends('layouts.admin')
@section('title', 'Edit Dosen')

@section('content')
    <h1 class="h3 mb-4">Edit Dosen</h1>

    <div class="col-lg-6">
        <form method="post" action="{{ route('admin.dosen.update', $dosen) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control @error('nik') is-invalid @enderror" name="nik"
                    value="{{ old('nik', $dosen->nik) }}">
                @error('nik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $dosen->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_telp" class="form-label">No Telp</label>
                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp"
                    value="{{ old('no_telp', $dosen->no_telp) }}">
                @error('no_telp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    value="{{ old('email', $dosen->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="prodi_id" class="form-label">Prodi</label>
                <select class="form-select @error('prodi_id') is-invalid @enderror" name="prodi_id">
                    <option value="">--pilih prodi--</option>
                    @foreach ($prodis as $prodi)
                        <option value="{{ $prodi->id }}" @selected(old('prodi_id', $dosen->prodi_id) == $prodi->id)>
                            {{ $prodi->nama_prodi }} ({{ $prodi->jenjang_studi }})
                        </option>
                    @endforeach
                </select>
                @error('prodi_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat">{{ old('alamat', $dosen->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
