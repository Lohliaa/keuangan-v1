@extends('layouts.app')
@section('title', 'FPA & LKH')
@section('heading', 'Monitoring FPA & LKH')
@section('content')

<div class="card p-3 mb-3">
    <form method="POST" action="{{ route('finance.accountability.store') }}" class="row g-2 align-items-end">
        @csrf

        <div class="col-md-2">
            <label class="form-label">Unit</label>
            <select name="unit_id" class="form-select" required>
                @foreach(\App\Models\Unit::where('is_active', true)->get() as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Bulan</label>
            <select name="period_month" class="form-select">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}">
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Tahun</label>
            <input name="period_year" type="number" value="2026" class="form-control">
        </div>

        <div class="col-md-2">
            <label class="form-label">Jenis</label>
            <select name="type" class="form-select">
                <option value="FPA">FPA</option>
                <option value="LKH">LKH</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Catatan</label>
            <input name="notes" class="form-control" placeholder="Opsional">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Catat Pengajuan
            </button>
        </div>
    </form>
</div>

    <div class="card p-3">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Periode</th>
                    <th>Dokumen</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>@forelse($items as $i)
                <tr>
                    <td>{{ $i->unit->name }}</td>
                    <td>{{ $i->period_month }}/{{ $i->period_year }}</td>
                    <td>{{ $i->type }}</td>
                    <td>{{ optional($i->submitted_at)->format('d/m/Y H:i') }}</td>
                    <td><span class="badge badge-soft">{{ $i->status }}</span></td>
            </tr>@empty<tr>
                    <td colspan="5" class="text-center muted">Belum ada pengajuan.</td>
                </tr>@endforelse
            </tbody>
        </table>{{ $items->links() }}
    </div>
@endsection