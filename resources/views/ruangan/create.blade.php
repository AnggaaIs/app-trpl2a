@extends('layouts.main')
@section('title', 'Data Ruangan')

@section('content')

    <h1 class="h2">Form Ruangan</h1>

    <div class="col-6">
        <form method="post" action="/ruangan">
            @csrf
            <div class="mb-2">

                <label for="kode_ruangan" class="form-label">Kode Ruangan</label>
                <input type="text" class="form-control @error('kode_ruangan') is-invalid @enderror" name="kode_ruangan"
                    value="{{ old('kode_ruangan') }}">
                @error('kode_ruangan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
                <input type="text" name="nama_ruangan" class="form-control @error('nama_ruangan') is-invalid @enderror"
                    value="{{ old('nama_ruangan') }}">
                @error('nama_ruangan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="gedung" class="form-label">Gedung</label>
                <input type="text" name="gedung" class="form-control @error('gedung') is-invalid @enderror"
                    value="{{ old('gedung') }}">
                @error('gedung')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="lantai" class="form-label">Lantai</label>
                <input type="text" name="lantai" class="form-control @error('lantai') is-invalid @enderror"
                    value="{{ old('lantai') }}">
                @error('lantai')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="kapasitas" class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas" class="form-control @error('kapasitas') is-invalid @enderror"
                    value="{{ old('kapasitas') }}">
                @error('kapasitas')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            value="{{ old('no_telp') }}">
            @error('no_telp')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
    </div>


    <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    </div>
@endsection
