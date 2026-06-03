@extends('layouts.main')
@section('title', 'Data Dosen')

@section('content')

    <h1 class="h2">Form Edit Dosen</h1>

    <div class="col-6">
        <form method="post" action="/dosen/{{ $dosen->id }}">
            @csrf
            @method('PUT')
            <div class="mb-2">

                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control @error('nik') is-invalid @enderror" name="nik"
                    value="{{ old('nik', $dosen->nik) }}">
                @error('nik')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $dosen->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="no_telp" class="form-label">No Telp</label>
                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp"
                    value="{{ old('no_telp', $dosen->no_telp) }}">
                @error('no_telp')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    value="{{ old('email', $dosen->email) }}">
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>
            <div class="mb-2">
                <label for="prodi" class="form-label">Prodi</label>
                <select class="form-select @error('prodi') is-invalid @enderror" name="prodi">
                    <option value="">--pilih prodi--</option>
                    <option value="MI" {{ old('prodi', $dosen->prodi) == 'MI' ? 'selected' : '' }}> MI</option>
                    <option value="TEKOM" {{ old('prodi', $dosen->prodi) == 'TEKOM' ? 'selected' : '' }}> TEKOM</option>
                    <option value="TRPL" {{ old('prodi', $dosen->prodi) == 'TRPL' ? 'selected' : '' }}> TRPL</option>

                </select>
                @error('prodi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>
            <div class="mb-2">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control @error('alamat')
                    is-invalid @enderror" name="alamat">{{ old('alamat', $dosen->alamat) }}</textarea>

            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection
