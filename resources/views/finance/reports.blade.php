@extends('layouts.app') 
@section('title', 'Laporan') 
@section('heading', 'Laporan Keuangan') 
@section('content')
    <div class="row g-3">
        @foreach([['Rekap Pagu dan Realisasi', 'Rekap anggaran berdasarkan unit, bidang, tahun, dan kategori.'], ['Laporan Pendapatan', 'Rekap pendapatan harian berdasarkan kategori dan periode.'], ['Monitoring FPA & LKH', 'Status pengumpulan dokumen pertanggungjawaban setiap unit.'], ['Rekap RKAS', 'Daftar RKAS, nilai pengajuan, dan status persetujuan.'], ['Daftar Aset', 'Inventaris aset dan informasi nilai perolehan.']] as [$title, $desc])
            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <div class="fw-bold mb-2">{{ $title }}</div>
                    <p class="muted">{{ $desc }}</p><span class="small text-muted">Rancangan laporan · tahap berikutnya</span>
                </div>
        </div>
        @endforeach
</div>
@endsection