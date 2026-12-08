<a href="{{ route('orangtua.dashboard') }}" class="sp-nav-link {{ request()->routeIs('orangtua.dashboard') ? 'active' : '' }}">
    <i class="fa-solid fa-house"></i>
    <span>Dashboard</span>
</a>

<div class="sp-menu-section">Keuangan Anak</div>
<a href="#" class="sp-nav-link {{ request()->routeIs('orangtua.tagihan.*') ? 'active' : '' }}">
    <i class="fa-solid fa-file-invoice-dollar"></i>
    <span>Tagihan Anak</span>
</a>
<a href="#" class="sp-nav-link {{ request()->routeIs('orangtua.riwayat.*') ? 'active' : '' }}">
    <i class="fa-solid fa-clock-rotate-left"></i>
    <span>Riwayat Pembayaran</span>
</a>

<div class="sp-menu-section">Akun</div>
<a href="#" class="sp-nav-link {{ request()->routeIs('orangtua.profil.*') ? 'active' : '' }}">
    <i class="fa-solid fa-user"></i>
    <span>Profil Saya</span>
</a>

<div class="sp-menu-section">Portal Orang Tua</div>
<a href="{{ route('orangtua.dashboard') }}" class="sp-nav-link {{ request()->routeIs('orangtua.dashboard') ? 'active' : '' }}">
    <i class="fa-solid fa-house"></i>
    <span>Ringkasan Anak</span>
</a>
<a href="{{ route('orangtua.tagihan.index') }}" class="sp-nav-link {{ request()->routeIs('orangtua.tagihan.*') ? 'active' : '' }}">
    <i class="fa-solid fa-file-invoice-dollar"></i>
    <span>Tagihan & Bayar</span>
</a>
<a href="{{ route('orangtua.riwayat.index') }}" class="sp-nav-link {{ request()->routeIs('orangtua.riwayat.*') ? 'active' : '' }}">
    <i class="fa-solid fa-clock-rotate-left"></i>
    <span>Riwayat & Kwitansi</span>
</a>