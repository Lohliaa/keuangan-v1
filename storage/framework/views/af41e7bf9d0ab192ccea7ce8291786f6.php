<?php $__env->startSection('title', 'Aset'); ?>
<?php $__env->startSection('heading', 'Manajemen Aset'); ?>
<?php $__env->startSection('content'); ?>
    <div class="alert alert-info">Data aset disiapkan untuk integrasi BIMA. Sinkronisasi belum diaktifkan karena membutuhkan
        endpoint/API, kredensial, dan pemetaan data dari sistem BIMA.</div>
    <div class="card p-3">
        <div class="d-flex justify-content-between mb-3">
            <h6 class="fw-bold">Daftar Aset</h6><span class="badge badge-soft"><?php echo e($items->total()); ?> data</span>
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
            <tbody><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($a->bima_asset_id ?: '—'); ?></td>
                    <td><?php echo e($a->name); ?></td>
                    <td><?php echo e($a->unit?->name ?: '—'); ?></td>
                    <td>Rp <?php echo e(number_format($a->purchase_price, 0, ',', '.')); ?></td>
                    <td><?php echo e($a->quantity); ?></td>
                    <td><?php echo e($a->purchase_date?->format('d/m/Y') ?: '—'); ?></td>
                    <td><?php echo e($a->condition ?: 'Belum dinilai'); ?></td>
            </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                    <td colspan="7" class="text-center muted">Belum ada data aset. Data dapat diimpor setelah pemetaan BIMA
                        disepakati.</td>
                </tr><?php endif; ?>
            </tbody>
        </table><?php echo e($items->links()); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keuangan\resources\views/finance/assets.blade.php ENDPATH**/ ?>