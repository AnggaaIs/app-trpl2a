@extends('layouts.admin')

@section('title', 'Data Prodi')

@section('content')
    <h1 class="h3 mb-4">Daftar Prodi</h1>
    <a href="{{ route('admin.prodi.create') }}" class="btn btn-primary mb-4">Tambah Prodi</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NO</th>
                <th>Nama Prodi</th>
                <th>Jenjang</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($prodis as $prodi)
                <tr>
                    <td>{{ $loop->iteration + ($prodis->currentPage() - 1) * $prodis->perPage() }}</td>
                    <td>{{ $prodi->nama_prodi }}</td>
                    <td>{{ $prodi->jenjang_studi }}</td>
                    <td>{{ $prodi->keterangan }}</td>
                    <td>
                        <form action="{{ route('admin.prodi.destroy', $prodi) }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</button>
                        </form>
                        <a href="{{ route('admin.prodi.edit', $prodi) }}" class="btn btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $prodis->links() }}
    </div>
@endsection
