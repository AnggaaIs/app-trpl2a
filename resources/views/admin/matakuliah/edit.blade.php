@extends('layouts.admin')
@section('title', 'Edit Mata Kuliah')

@section('content')
    <h1 class="h3 mb-4">Edit Mata Kuliah</h1>

    <div class="col-lg-6">
        <form method="post" action="{{ route('admin.matakuliah.update', $matakuliah) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="kode_matakuliah" class="form-label">Kode Mata Kuliah</label>
                <input type="text" class="form-control @error('kode_matakuliah') is-invalid @enderror"
                    name="kode_matakuliah" value="{{ old('kode_matakuliah', $matakuliah->kode_matakuliah) }}">
                @error('kode_matakuliah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_matakuliah" class="form-label">Nama Mata Kuliah</label>
                <input type="text" name="nama_matakuliah"
                    class="form-control @error('nama_matakuliah') is-invalid @enderror"
                    value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}">
                @error('nama_matakuliah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="semester" class="form-label">Semester</label>
                <input type="number" name="semester" class="form-control @error('semester') is-invalid @enderror"
                    value="{{ old('semester', $matakuliah->semester) }}">
                @error('semester')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jenis_matakuliah" class="form-label">Jenis Mata Kuliah</label>
                <select class="form-select @error('jenis_matakuliah') is-invalid @enderror" name="jenis_matakuliah">
                    <option value="">--pilih jenis--</option>
                    <option value="Teori" @selected(old('jenis_matakuliah', $matakuliah->jenis_matakuliah) == 'Teori')>Teori</option>
                    <option value="Praktek" @selected(old('jenis_matakuliah', $matakuliah->jenis_matakuliah) == 'Praktek')>Praktek</option>
                </select>
                @error('jenis_matakuliah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="sks" class="form-label">SKS</label>
                <input type="number" name="sks" class="form-control @error('sks') is-invalid @enderror"
                    value="{{ old('sks', $matakuliah->sks) }}">
                @error('sks')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jam" class="form-label">Jam</label>
                <input type="number" name="jam" class="form-control @error('jam') is-invalid @enderror"
                    value="{{ old('jam', $matakuliah->jam) }}">
                @error('jam')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" name="keterangan">{{ old('keterangan', $matakuliah->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
