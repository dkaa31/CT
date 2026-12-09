<nav class="rs-navbar d-flex align-items-center justify-content-between" style="position:relative;">

    {{-- Logo --}}
    <a href="{{ auth()->user()?->isAdmin() ? route('admin.dashboard') : route('beranda') }}" class="brand-logo">
        <div class="rs-avatar" style="width:30px;height:30px;font-size:12px;border-radius:6px;">
            <i class="bi bi-journals"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-1">
                <span style="font-size:14px;font-weight:800;color:#0d0d0d;letter-spacing:-0.3px;">RESTUDY</span>
                <span class="badge-lofi">Lo-Fi</span>
            </div>
            <span style="font-size:10px;color:#8a8a8a;font-weight:400;display:block;line-height:1.2;">Manajemen Belajar &amp; Istirahat</span>
        </div>
    </a>

    {{-- Desktop nav links (hanya mahasiswa) --}}
    @auth
        @if(auth()->user()->isMahasiswa())
        <div class="rs-nav-links d-flex align-items-center gap-1">
            <a href="{{ route('beranda') }}"   class="nav-link {{ request()->routeIs('beranda')   ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('catat') }}"     class="nav-link {{ request()->routeIs('catat')     ? 'active' : '' }}">Catat</a>
            <a href="{{ route('ringkasan') }}" class="nav-link {{ request()->routeIs('ringkasan') ? 'active' : '' }}">Ringkasan</a>
            <a href="{{ route('atur') }}"      class="nav-link {{ request()->routeIs('atur')      ? 'active' : '' }}">Atur</a>
        </div>
        @elseif(auth()->user()->isAdmin())
        <div class="rs-nav-links d-flex align-items-center gap-1">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.mahasiswa') }}" class="nav-link {{ request()->routeIs('admin.mahasiswa') ? 'active' : '' }}">Mahasiswa</a>
        </div>
        @endif
    @endauth

    {{-- Kanan: user info + logout + hamburger --}}
    <div class="d-flex align-items-center gap-2">
        @auth
        <div class="rs-user-badge">
            <strong>{{ Str::limit(auth()->user()->name, 20) }}</strong>
            {{ auth()->user()->isAdmin() ? 'Administrator' : 'NIM: ' . (auth()->user()->nim ?? '—') }}
        </div>
        <div class="rs-avatar" title="{{ auth()->user()->name }}">
            <i class="bi bi-person-fill" style="font-size:14px;"></i>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="d-none d-md-block">
            @csrf
            <button type="submit" class="btn-rs-outline btn-sm"
                style="font-size:11px;padding:5px 10px;cursor:pointer;background:none;">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
        @endauth

        <button class="rs-toggler" id="rsMenuToggle" onclick="toggleMobileMenu()" aria-label="Menu">
            <i class="bi bi-list" id="rsMenuIcon"></i>
        </button>
    </div>

    {{-- Mobile dropdown --}}
    <div class="rs-mobile-menu" id="rsMobileMenu">
        @auth
            @if(auth()->user()->isMahasiswa())
                <a href="{{ route('beranda') }}"   class="nav-link {{ request()->routeIs('beranda')   ? 'active' : '' }}"><i class="bi bi-house me-2"></i>Beranda</a>
                <a href="{{ route('catat') }}"     class="nav-link {{ request()->routeIs('catat')     ? 'active' : '' }}"><i class="bi bi-pencil me-2"></i>Catat</a>
                <a href="{{ route('ringkasan') }}" class="nav-link {{ request()->routeIs('ringkasan') ? 'active' : '' }}"><i class="bi bi-graph-up me-2"></i>Ringkasan</a>
                <a href="{{ route('atur') }}"      class="nav-link {{ request()->routeIs('atur')      ? 'active' : '' }}"><i class="bi bi-gear me-2"></i>Atur</a>
            @elseif(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a href="{{ route('admin.mahasiswa') }}" class="nav-link {{ request()->routeIs('admin.mahasiswa') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Mahasiswa</a>
            @endif
            <hr style="border-color:#e0e0e0;margin:8px 0;">
            <div style="font-size:11px;color:#8a8a8a;padding:4px 12px 8px;">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name }}
                &bull; {{ auth()->user()->isAdmin() ? 'Admin' : 'Sem ' . auth()->user()->semester }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 text-start"
                    style="background:none;border:none;cursor:pointer;color:#c62828;font-weight:600;">
                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                </button>
            </form>
        @endauth
    </div>

</nav>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('rsMobileMenu');
    const icon = document.getElementById('rsMenuIcon');
    const isOpen = menu.classList.toggle('open');
    icon.className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
}
document.addEventListener('click', function(e) {
    const nav  = document.querySelector('.rs-navbar');
    const menu = document.getElementById('rsMobileMenu');
    if (menu && !nav.contains(e.target)) {
        menu.classList.remove('open');
        const icon = document.getElementById('rsMenuIcon');
        if (icon) icon.className = 'bi bi-list';
    }
});
</script>
