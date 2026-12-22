@extends('layouts.app')
@section('title', 'Aset')
@section('heading', 'Manajemen Aset')
@section('content')
    <div class="alert alert-info">Data aset disiapkan untuk integrasi BIMA. Sinkronisasi belum diaktifkan karena membutuhkan
        endpoint/API, kredensial, dan pemetaan data dari sistem BIMA.</div>
    <div class="card p-3">
        <div class="d-flex justify-content-between mb-3">
            <h6 class="fw-bold">Daftar Aset</h6><span class="badge badge-soft">{{ $items->total() }} data</span>
        </div>
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>ID BIMA</th>
                    <th>Nama Aset</th>
                    <th>Unit</th>
                    <th>Harga Perolehan</th>
                    <th>Jumlah</th>
                    <th>Tanggal Perolehan</th>
                    <th>Kondisi</th>
                </tr>
            </thead>
            <tbody>@forelse($items as $a)
                <tr>
                    <td>{{ $a->bima_asset_id ?: '—' }}</td>
                    <td>{{ $a->name }}</td>
                    <td>{{ $a->unit?->name ?: '—' }}</td>
                    <td>Rp {{ number_format($a->purchase_price, 0, ',', '.') }}</td>
                    <td>{{ $a->quantity }}</td>
                    <td>{{ $a->purchase_date?->format('d/m/Y') ?: '—' }}</td>
                    <td>{{ $a->condition ?: 'Belum dinilai' }}</td>
            </tr>@empty<tr>
                    <td colspan="7" class="text-center muted">Belum ada data aset. Data dapat diimpor setelah pemetaan BIMA
                        disepakati.</td>
                </tr>@endforelse
            </tbody>
        </table>{{ $items->links() }}
    </div>
@endsection