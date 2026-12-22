<?php $__env->startSection('title', 'RKAS'); ?>
<?php $__env->startSection('heading', 'Rencana Kegiatan dan Anggaran Sekolah'); ?>
<?php $__env->startSection('content'); ?>
    <div class="card p-3 mb-3">
        <h6 class="fw-bold">Buat Draft RKAS</h6>
        <form method="POST" action="<?php echo e(route('finance.rkas.store')); ?>" class="row g-2"><?php echo csrf_field(); ?><div class="col-md-3"><select
                    name="unit_id" class="form-select" required>
                    <option value="">Pilih unit</option><?php $__currentLoopData = $units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <?php $__currentLoopData = ['Penyusunan', 'Pengajuan', 'Pemeriksaan', 'Persetujuan', 'Pengesahan', 'Realisasi', 'Evaluasi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span
            class="badge rounded-pill text-bg-light border p-2"><?php echo e($i + 1); ?>. <?php echo e($step); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <tbody><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($item->unit->name); ?></td>
                    <td><?php echo e($item->title); ?></td>
                    <td><?php echo e($item->fiscal_year); ?></td>
                    <td>Rp <?php echo e(number_format($item->total_amount, 0, ',', '.')); ?></td>
                    <td><span class="badge badge-soft"><?php echo e(ucfirst($item->status)); ?></span></td>
                    <td><?php if($item->status === 'draft'): ?>
                        <form method="POST" action="<?php echo e(route('finance.rkas.submit', $item)); ?>"><?php echo csrf_field(); ?><button
                    class="btn btn-sm btn-outline-primary">Ajukan</button></form><?php else: ?>—<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center muted">Belum ada RKAS.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table><?php echo e($items->links()); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keuangan\resources\views/finance/rkas.blade.php ENDPATH**/ ?>