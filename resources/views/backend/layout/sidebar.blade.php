<nav class="mt-6">
    <div class="px-4">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Menu Utama</p>
    </div>

    <a href="{{ route('admin.dashboard.index') }}"
        class="sidebar-item flex items-center px-6 py-3 {{ request()->routeIs('admin.dashboard.index') ? 'text-gray-900 font-bold' : 'text-gray-700' }}">
        <span class="text-xl mr-3">📊</span>
        <span class="font-medium">Dashboard</span>
    </a>

    <a href="{{ route('admin.kategori.index') }}"
        class="sidebar-item flex items-center px-6 py-3 {{ request()->routeIs('admin.kategori.index') ? 'text-gray-900 font-bold' : 'text-gray-700' }}">
        <span class="text-xl mr-3">🎨</span>
        <span class="font-medium">Kategori</span>
    </a>
    <a href="{{ route('admin.musik.index') }}"
        class="sidebar-item flex items-center px-6 py-3 {{ request()->routeIs('admin.musik.index') ? 'text-gray-900 font-bold' : 'text-gray-700' }}">
        <span class="text-xl mr-3">🎨</span>
        <span class="font-medium">Musik</span>
    </a>
    <a href="{{ route('admin.tema.index') }}"
        class="sidebar-item flex items-center px-6 py-3 {{ request()->routeIs('admin.tema.*') ? 'text-gray-900 font-bold' : 'text-gray-700' }}">

        <span class="text-xl mr-3">🎨</span>
        <span class="font-medium">Tema</span>
    </a>


    <a href="{{ route('admin.user.index') }}"
        class="sidebar-item flex items-center px-6 py-3 {{ request()->routeIs('admin.user.index') ? 'text-gray-900 font-bold' : 'text-gray-700' }}">
        <span class="text-xl mr-3">👤</span>
        <span class="font-medium">Akun</span>
    </a>

    {{-- <a href="{{ route('admin.pelanggan') }}"
        class="sidebar-item flex items-center px-6 py-3 {{ request()->routeIs('admin.pelanggan') ? 'text-gray-900 font-bold' : 'text-gray-700' }}">
        <span class="text-xl mr-3">👥</span>
        <span class="font-medium">Pelanggan</span>
    </a> --}}

    {{-- <a href="{{ route('admin.vendor') }}"
        class="sidebar-item flex items-center px-6 py-3 {{ request()->routeIs('admin.vendor') ? 'text-gray-900 font-bold' : 'text-gray-700' }}">
        <span class="text-xl mr-3">🏪</span>
        <span class="font-medium">Vendor</span>
    </a> --}}

    <div class="px-4 mt-8">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Lainnya</p>
    </div>

    <a href="#" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-gray-900">
        <span class="text-xl mr-3">⚙️</span>
        <span class="font-medium">Pengaturan</span>
    </a>

    <a href="#" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-gray-900">
        <span class="text-xl mr-3">📞</span>
        <span class="font-medium">Bantuan</span>
    </a>
</nav>
