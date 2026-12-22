@extends('layouts.app') 
@section('title', 'Pendapatan') 
@section('heading', 'Pencatatan Pendapatan Harian')
@section('content')
    <div class="card p-3 mb-3">
        <form method="POST" action="{{ route('finance.income.store') }}" class="row g-2 align-items-end">@csrf<div
                class="col-md-2"><label class="form-label">Tanggal</label><input type="date" name="date"
                    value="{{ now()->toDateString() }}" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Kategori</label><select name="category"
                    class="form-select">@foreach(['SPP', 'DPP', 'Injar', 'Seragam', 'Sekolah Orang Tua', 'Iuran Komite', 'SPP Asrama', 'DPP Asrama', 'Fasilitas Asrama', 'Injar Indent', 'Orang Tua Asuh', 'Beasiswa Cindekia', 'Donasi Rumah Quran', 'Lainnya'] as $c)
                    <option>{{ $c }}</option>@endforeach
                </select></div>
            <div class="col-md-2"><label class="form-label">Unit (opsional)</label><select name="unit_id"
                    class="form-select">
                    <option value="">-</option>@foreach($units as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                </select></div>
            <div class="col-md-2"><label class="form-label">Nominal (Rp)</label><input type="number" min="1" name="amount"
                    class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Keterangan</label><input name="description"
                    class="form-control"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Simpan</button></div>
        </form>
    </div>
    <div class="card p-3">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Unit</th>
                    <th>Nominal</th>
                </tr>
            </thead>
            <tbody>@forelse($items as $i)
                <tr>
                    <td>{{ $i->date->format('d/m/Y') }}</td>
                    <td>{{ $i->category }}</td>
                    <td>{{ $i->description ?: '—' }}</td>
                    <td>{{ $i->unit?->name ?: '—' }}</td>
                    <td>Rp {{ number_format($i->amount, 0, ',', '.') }}</td>
            </tr>@empty<tr>
                    <td colspan="5" class="text-center muted">Belum ada transaksi.</td>
                </tr>@endforelse
            </tbody>
        </table>{{ $items->links() }}
</div>
@endsection