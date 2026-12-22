<?php $__env->startSection('title', 'FPA & LKH'); ?>
<?php $__env->startSection('heading', 'Monitoring FPA & LKH'); ?>
<?php $__env->startSection('content'); ?>

<div class="card p-3 mb-3">
    <form method="POST" action="<?php echo e(route('finance.accountability.store')); ?>" class="row g-2 align-items-end">
        <?php echo csrf_field(); ?>

        <div class="col-md-2">
            <label class="form-label">Unit</label>
            <select name="unit_id" class="form-select" required>
                <?php $__currentLoopData = \App\Models\Unit::where('is_active', true)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Bulan</label>
            <select name="period_month" class="form-select">
                <?php for($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo e($m); ?>">
                        <?php echo e(\Carbon\Carbon::create()->month($m)->translatedFormat('F')); ?>

                    </option>
                <?php endfor; ?>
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
            <tbody><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($i->unit->name); ?></td>
                    <td><?php echo e($i->period_month); ?>/<?php echo e($i->period_year); ?></td>
                    <td><?php echo e($i->type); ?></td>
                    <td><?php echo e(optional($i->submitted_at)->format('d/m/Y H:i')); ?></td>
                    <td><span class="badge badge-soft"><?php echo e($i->status); ?></span></td>
            </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                    <td colspan="5" class="text-center muted">Belum ada pengajuan.</td>
                </tr><?php endif; ?>
            </tbody>
        </table><?php echo e($items->links()); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keuangan\resources\views/finance/accountability.blade.php ENDPATH**/ ?>