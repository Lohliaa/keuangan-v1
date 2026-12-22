@extends('layouts.app')
@section('title', 'RKAS')
@section('heading', 'Rencana Kegiatan dan Anggaran Sekolah')
@section('content')
    <div class="card p-3 mb-3">
        <h6 class="fw-bold">Buat Draft RKAS</h6>
        <form method="POST" action="{{ route('finance.rkas.store') }}" class="row g-2">@csrf<div class="col-md-3"><select
                    name="unit_id" class="form-select" required>
                    <option value="">Pilih unit</option>@foreach($units as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                </select></div>
            <div class="col-md-2"><input name="fiscal_year" type="number" class="form-control" value="2026" required></div>
            <div class="col-md-3"><input name="title" class="form-control" placeholder="Nama dokumen RKAS" required></div>
            <div class="col-md-2"><input name="total_amount" type="number" min="0" class="form-control"
                    placeholder="Total (Rp)" required></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Buat Draft</button></div>
            <div class="col-12"><textarea name="notes" class="form-control" rows="2"
                    placeholder="Catatan (opsional)"></textarea></div>
        </form>
    </div>
    <div class="card p-3 mb-3">
        <h6 class="fw-bold">Alur RKAS</h6>
        <div class="d-flex flex-wrap gap-2">
            @foreach(['Penyusunan', 'Pengajuan', 'Pemeriksaan', 'Persetujuan', 'Pengesahan', 'Realisasi', 'Evaluasi'] as $i => $step)<span
            class="badge rounded-pill text-bg-light border p-2">{{ $i + 1 }}. {{ $step }}</span>@endforeach
        </div>
    </div>
    <div class="card p-3">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Dokumen</th>
                    <th>Tahun</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>@forelse($items as $item)
                <tr>
                    <td>{{ $item->unit->name }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->fiscal_year }}</td>
                    <td>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                    <td><span class="badge badge-soft">{{ ucfirst($item->status) }}</span></td>
                    <td>@if($item->status === 'draft')
                        <form method="POST" action="{{ route('finance.rkas.submit', $item) }}">@csrf<button
                    class="btn btn-sm btn-outline-primary">Ajukan</button></form>@else—@endif
                    </td>
                </tr>
            @empty
                    <tr>
                        <td colspan="6" class="text-center muted">Belum ada RKAS.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>{{ $items->links() }}
    </div>
@endsection