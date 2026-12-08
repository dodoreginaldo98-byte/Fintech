@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Akun Pengguna')

@section('breadcrumb')
    <li class="breadcrumb-item">Pengaturan Sistem</li>
    <li class="breadcrumb-item active">Manajemen Pengguna</li>
@endsection

@section('content')
<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 220px;" placeholder="Cari nama / email...">
            <select name="role" class="form-select" style="width: 160px;">
                <option value="">Semua Role</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="bendahara" {{ $role === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                <option value="orangtua" {{ $role === 'orangtua' ? 'selected' : '' }}>Orang Tua</option>
            </select>
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Filter</button>
            @if($cari || $role)
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.users.create') }}" class="btn btn-sp-teal">
            <i class="fa-solid fa-user-plus me-1"></i> Tambah Pengguna
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Hak Akses (Role)</th>
                    <th width="140" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $idx => $u)
                <tr>
                    <td>{{ $users->firstItem() + $idx }}</td>
                    <td class="fw-bold">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge bg-dark">ADMIN</span>
                        @elseif($u->role === 'bendahara')
                            <span class="badge bg-primary">BENDAHARA</span>
                        @else
                            <span class="badge bg-success">ORANG TUA</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline form-hapus" data-nama="Akun {{ $u->name }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Tidak ada data pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection