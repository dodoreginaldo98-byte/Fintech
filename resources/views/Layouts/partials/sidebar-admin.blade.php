<a href="{{ route('admin.dashboard') }}" class="sp-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <i class="fa-solid fa-gauge-high"></i>
    <span>Dashboard</span>
</a>

@php $prefix = auth()->user()->role; @endphp

<div class="sp-menu-section">Master Data</div>
<a href="{{ route($prefix . '.siswa.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.siswa.*') ? 'active' : '' }}">
    <i class="fa-solid fa-user-graduate"></i>
    <span>Data Siswa</span>
</a>
<a href="{{ route($prefix . '.kelas.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.kelas.*') ? 'active' : '' }}">
    <i class="fa-solid fa-school"></i>
    <span>Data Kelas</span>
</a>
<a href="{{ route($prefix . '.tahun-ajaran.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.tahun-ajaran.*') ? 'active' : '' }}">
    <i class="fa-solid fa-calendar-days"></i>
    <span>Tahun Ajaran</span>
</a>
<a href="{{ route($prefix . '.jenis-biaya.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.jenis-biaya.*') ? 'active' : '' }}">
    <i class="fa-solid fa-tags"></i>
    <span>Jenis Biaya</span>
</a>

<div class="sp-menu-section">Tagihan & Pembayaran</div>
<a href="{{ route($prefix . '.tagihan.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.tagihan.*') ? 'active' : '' }}">
    <i class="fa-solid fa-file-invoice-dollar"></i>
    <span>Tagihan Siswa</span>
</a>
<a href="{{ route($prefix . '.pembayaran.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.pembayaran.*') ? 'active' : '' }}">
    <i class="fa-solid fa-money-bill-wave"></i>
    <span>Pembayaran</span>
</a>
<a href="{{ route($prefix . '.tunggakan.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.tunggakan.*') ? 'active' : '' }}">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span>Tunggakan</span>
</a>

<div class="sp-menu-section">Anggaran & Keuangan</div>
<a href="{{ route($prefix . '.pos-anggaran.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.pos-anggaran.*') ? 'active' : '' }}">
    <i class="fa-solid fa-folder-tree"></i>
    <span>Pos Anggaran</span>
</a>
<a href="{{ route($prefix . '.anggaran.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.anggaran.*') ? 'active' : '' }}">
    <i class="fa-solid fa-calculator"></i>
    <span>Rencana Anggaran</span>
</a>
<a href="{{ route($prefix . '.transaksi.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.transaksi.*') ? 'active' : '' }}">
    <i class="fa-solid fa-right-left"></i>
    <span>Transaksi Keuangan</span>
</a>
<a href="{{ route($prefix . '.bukti.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.bukti.*') ? 'active' : '' }}">
    <i class="fa-solid fa-receipt"></i>
    <span>Bukti Transaksi</span>
</a>
<a href="{{ route($prefix . '.monitoring.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.monitoring.*') ? 'active' : '' }}">
    <i class="fa-solid fa-chart-pie"></i>
    <span>Monitoring Realisasi</span>
</a>

<div class="sp-menu-section">Laporan</div>
<a href="{{ route($prefix . '.laporan.arus-kas') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.laporan.arus-kas*') ? 'active' : '' }}">
    <i class="fa-solid fa-water"></i>
    <span>Arus Kas</span>
</a>
<a href="{{ route($prefix . '.laporan.periodik') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.laporan.periodik*') ? 'active' : '' }}">
    <i class="fa-solid fa-file-lines"></i>
    <span>Laporan Bulanan & Tahunan</span>
</a>
<a href="{{ route($prefix . '.insight.index') }}" class="sp-nav-link {{ request()->routeIs($prefix . '.insight.*') ? 'active' : '' }}">
    <i class="fa-solid fa-lightbulb"></i>
    <span>Insight Keuangan</span>
</a>

<div class="sp-menu-section">Pengaturan Sistem</div>
<a href="{{ route('admin.users.index') }}" class="sp-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
    <i class="fa-solid fa-users-gear"></i>
    <span>Manajemen Pengguna</span>
</a>
<a href="{{ route('admin.sekolah.edit') }}" class="sp-nav-link {{ request()->routeIs('admin.sekolah.*') ? 'active' : '' }}">
    <i class="fa-solid fa-school"></i>
    <span>Profil Sekolah</span>
</a>