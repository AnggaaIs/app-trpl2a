@extends('layouts.main')

@section('content')
    <div class="mt-5 text-center">
        <h1 class="display-5 fw-bold">Sistem Informasi Akademik</h1>
        <p class="lead text-muted">Jurusan Teknologi Informasi</p>

        @auth
            <div class="mt-4">
                <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>!</p>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.home') }}" class="btn btn-primary">Panel Admin</a>
                @endif
            </div>
        @else
            <div class="mt-4 d-flex justify-content-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary">Daftar</a>
            </div>
        @endauth
    </div>
@endsection
