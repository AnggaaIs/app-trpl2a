<header>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="/">SIAKAD</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                    </li>
                </ul>

                @auth
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-light small">{{ auth()->user()->name }}</span>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.home') }}" class="btn btn-outline-warning btn-sm">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </div>
                @else
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-light">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-light">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</header>
