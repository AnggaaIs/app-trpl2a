<ul class="nav nav-pills flex-column mb-auto gap-1">
    <li class="nav-item">
        <a href="{{ route('admin.home') }}"
            class="nav-link {{ request()->routeIs('admin.home') ? 'active' : 'text-white' }}">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.dosen.index') }}"
            class="nav-link {{ request()->routeIs('admin.dosen.*') ? 'active' : 'text-white' }}">
            <i class="bi bi-people me-2"></i>
            Dosen
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.mahasiswa.index') }}"
            class="nav-link {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : 'text-white' }}">
            <i class="bi bi-mortarboard me-2"></i>
            Mahasiswa
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.matakuliah.index') }}"
            class="nav-link {{ request()->routeIs('admin.matakuliah.*') ? 'active' : 'text-white' }}">
            <i class="bi bi-book me-2"></i>
            Mata Kuliah
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.prodi.index') }}"
            class="nav-link {{ request()->routeIs('admin.prodi.*') ? 'active' : 'text-white' }}">
            <i class="bi bi-grid me-2"></i>
            Prodi
        </a>
    </li>
</ul>
