@extends('layouts.main')

@section('content')
    <h1 class="display-1">Daftar Ruangan Jurusan TI</h1>
    <a href="ruangan/create" class="btn btn-primary mb-4">Tambah Ruangan</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NO</th>
                <th>Kode Ruangan</th>
                <th>Nama Ruangan</th>
                <th>Gedung</th>
                <th>Lantai</th>
                <th>Kapasitas</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ruangans as $ruangan)
                <tr>
                    <td>{{ $loop->iteration + ($ruangans->currentPage() - 1) * $ruangans->perPage() }}</td>
                    <td>{{ $ruangan->kode_ruangan }}</td>
                    <td>{{ $ruangan->nama_ruangan }}</td>
                    <td>{{ $ruangan->gedung }}</td>
                    <td>{{ $ruangan->lantai }}</td>
                    <td>{{ $ruangan->kapasitas }}</td>
                    <td>{{ $ruangan->keterangan }}</td>
                    {{-- delete and edit action --}}
                    <td>
                        <form action="/ruangan/{{ $ruangan->id }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')

                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</button>

                        </form>
                        <a href="/ruangan/{{ $ruangan->id }}/edit" class="btn btn-warning">Edit</a>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $ruangans->links() }}
    </div>
@endsection
