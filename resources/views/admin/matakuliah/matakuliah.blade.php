@extends('layouts.admin')

@section('title', 'Data Mata Kuliah')

@section('content')
    <h1 class="h3 mb-4">Daftar Mata Kuliah</h1>
    <a href="{{ route('admin.matakuliah.create') }}" class="btn btn-primary mb-4">Tambah Mata Kuliah</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NO</th>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>Semester</th>
                <th>Jenis</th>
                <th>SKS</th>
                <th>Jam</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($matakuliahs as $matakuliah)
                <tr>
                    <td>{{ $loop->iteration + ($matakuliahs->currentPage() - 1) * $matakuliahs->perPage() }}</td>
                    <td>{{ $matakuliah->kode_matakuliah }}</td>
                    <td>{{ $matakuliah->nama_matakuliah }}</td>
                    <td>{{ $matakuliah->semester }}</td>
                    <td>{{ $matakuliah->jenis_matakuliah }}</td>
                    <td>{{ $matakuliah->sks }}</td>
                    <td>{{ $matakuliah->jam }}</td>
                    <td>{{ $matakuliah->keterangan }}</td>
                    <td>
                        <form action="{{ route('admin.matakuliah.destroy', $matakuliah) }}" method="post"
                            class="d-inline">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</button>
                        </form>
                        <a href="{{ route('admin.matakuliah.edit', $matakuliah) }}" class="btn btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $matakuliahs->links() }}
    </div>
@endsection
