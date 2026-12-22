@extends('layouts.app') 
@section('title', 'Anggaran') 
@section('heading', 'Manajemen Anggaran') 
@section('content')
    <div class="card p-3 mb-3">
        <form method="POST" action="{{ route('finance.budgets.store') }}" class="row g-2 align-items-end">@csrf<div
                class="col-md-3"><label class="form-label">Unit/Bidang</label><select name="unit_id" class="form-select"
                    required>@foreach(\App\Models\Unit::where('is_active', true)->get() as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                </select></div>
            <div class="col-md-2"><label class="form-label">Tahun</label><input name="fiscal_year" type="number"
                    class="form-control" value="2026" required></div>
            <div class="col-md-3"><label class="form-label">Kategori</label><input name="category" class="form-control"
                    placeholder="Operasional" required></div>
            <div class="col-md-2"><label class="form-label">Pagu (Rp)</label><input name="ceiling" type="number" min="0"
                    class="form-control" required></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Tambah Pagu</button></div>
        </form>
    </div>
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Unit/Bidang</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Pagu</th>
                        <th>Realisasi</th>
                        <th>Sisa</th>
                        <th>Serapan</th>
                    </tr>
                </thead>
                <tbody>@foreach($budgets as $b)
                    <tr>
                        <td>{{ $b->unit->name }}</td>
                        <td>{{ $b->fiscal_year }}</td>
                        <td>{{ $b->category }}</td>
                        <td>Rp {{ number_format($b->ceiling, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($b->realization, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($b->remaining, 0, ',', '.') }}</td>
                        <td style="min-width:130px">
                            <div class="progress" style="height:7px">
                                <div class="progress-bar"
                                    style="width:{{ $b->ceiling > 0 ? min(100, $b->realization / $b->ceiling * 100) : 0 }}%;background:#42909B">
                                </div>
                            </div>
                        </td>
                </tr>@endforeach
                </tbody>
            </table>
        </div>{{ $budgets->links() }}
</div>
@endsection