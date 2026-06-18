@extends('layouts.admin')
@section('title', 'Tambah Prodi')

@section('content')
    <h1 class="h3 mb-4">Tambah Prodi</h1>

    <div class="col-lg-6">
        <form method="post" action="{{ route('admin.prodi.store') }}">
            @csrf
            <div class="mb-3">
                <label for="nama_prodi" class="form-label">Nama Prodi</label>
                <input type="text" class="form-control @error('nama_prodi') is-invalid @enderror" name="nama_prodi"
                    value="{{ old('nama_prodi') }}">
                @error('nama_prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jenjang_studi" class="form-label">Jenjang Studi</label>
                <select class="form-select @error('jenjang_studi') is-invalid @enderror" name="jenjang_studi">
                    <option value="">--pilih jenjang--</option>
                    <option value="D2" @selected(old('jenjang_studi') == 'D2')>D2</option>
                    <option value="D3" @selected(old('jenjang_studi') == 'D3')>D3</option>
                    <option value="D4" @selected(old('jenjang_studi') == 'D4')>D4</option>
                    <option value="S1" @selected(old('jenjang_studi') == 'S1')>S1</option>
                    <option value="S2" @selected(old('jenjang_studi') == 'S2')>S2</option>
                </select>
                @error('jenjang_studi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" name="keterangan">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection
