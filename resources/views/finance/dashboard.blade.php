@extends('layouts.app') 
@section('title', 'Dashboard') 
@section('heading', 'Dashboard Keuangan') 
@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <div class="muted">Total Pagu Anggaran</div>
                <div class="metric">Rp {{ number_format($ceiling, 0, ',', '.') }}</div><small class="muted">Tahun
                    {{ now()->year }}</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="muted">Realisasi Anggaran</div>
                <div class="metric">Rp {{ number_format($realization, 0, ',', '.') }}</div><small class="muted">Akumulasi
                    realisasi</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="muted">Sisa Anggaran</div>
                <div class="metric text-success">Rp {{ number_format($ceiling - $realization, 0, ',', '.') }}</div><small
                    class="muted">Pagu dikurangi realisasi</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="muted">Pendapatan Bulan Ini</div>
                <div class="metric">Rp {{ number_format($income, 0, ',', '.') }}</div><small class="muted">Catatan pendapatan
                    masuk</small>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card p-3">
                <div class="d-flex justify-content-between">
                    <h6 class="fw-bold">Ringkasan Anggaran per Unit</h6><a href="{{ route('finance.budgets') }}">Lihat
                        semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Unit/Bidang</th>
                                <th>Pagu</th>
                                <th>Realisasi</th>
                                <th>Sisa</th>
                            </tr>
                        </thead>
                        <tbody>@forelse($budgets as $b)
                            <tr>
                                <td>{{ $b->unit->name }}</td>
                                <td>Rp {{ number_format($b->ceiling, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($b->realization, 0, ',', '.') }}</td>
                                <td class="text-success">Rp {{ number_format($b->remaining, 0, ',', '.') }}</td>
                        </tr>@empty<tr>
                                <td colspan="4" class="text-center muted">Belum ada data anggaran.</td>
                            </tr>@endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-3 mb-3">
                <h6 class="fw-bold">Perlu Ditindaklanjuti</h6>
                <div class="d-flex justify-content-between py-2 border-bottom"><span>FPA/LKH menunggu
                        verifikasi</span><b>{{ $pending }}</b></div>
                <div class="d-flex justify-content-between py-2"><span>RKAS dalam proses</span><b>{{ $rkasPending }}</b>
                </div>
            </div>
            <div class="card p-3">
                <h6 class="fw-bold">Akses cepat</h6><a class="btn btn-primary w-100 mb-2"
                    href="{{ route('finance.income') }}">+ Catat Pendapatan</a><a class="btn btn-outline-secondary w-100"
                    href="{{ route('finance.rkas') }}">Kelola RKAS</a>
            </div>
        </div>
</div>
@endsection