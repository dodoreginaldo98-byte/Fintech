@extends('layouts.app')

@section('title', 'Portal Orang Tua')
@section('page-title', 'Dashboard Orang Tua')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Portal Orang Tua</a></li>
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-danger">
            <div class="small text-muted fw-semibold">Tagihan Belum Dibayar</div>
            <h4 class="fw-bold mt-1 mb-0 text-danger">{{ format_rupiah($ringkasan['total_tagihan_aktif']) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-success">
            <div class="small text-muted fw-semibold">Total Sudah Dibayar</div>
            <h4 class="fw-bold mt-1 mb-0 text-success">{{ format_rupiah($ringkasan['sudah_dibayar']) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-warning">
            <div class="small text-muted fw-semibold">Status Pembayaran</div>
            <h5 class="fw-bold mt-1 mb-0 text-dark">{{ $ringkasan['status_terakhir'] }}</h5>
        </div>
    </div>
</div>

<div class="card card-sp p-4">
    <h5 class="fw-bold mb-2">Selamat Datang di Portal Orang Tua SPPedia</h5>
    <p class="text-muted mb-0">
        Melalui portal ini Anda dapat memantau rincian tagihan sekolah anak, melakukan simulasi pembayaran digital, dan mengunduh bukti kwitansi resmi.
    </p>
</div>
@endsection