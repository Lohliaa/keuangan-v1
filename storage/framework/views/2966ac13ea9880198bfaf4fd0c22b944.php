 
<?php $__env->startSection('title', 'Pendapatan'); ?> 
<?php $__env->startSection('heading', 'Pencatatan Pendapatan Harian'); ?>
<?php $__env->startSection('content'); ?>
    <div class="card p-3 mb-3">
        <form method="POST" action="<?php echo e(route('finance.income.store')); ?>" class="row g-2 align-items-end"><?php echo csrf_field(); ?><div
                class="col-md-2"><label class="form-label">Tanggal</label><input type="date" name="date"
                    value="<?php echo e(now()->toDateString()); ?>" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">Kategori</label><select name="category"
                    class="form-select"><?php $__currentLoopData = ['SPP', 'DPP', 'Injar', 'Seragam', 'Sekolah Orang Tua', 'Iuran Komite', 'SPP Asrama', 'DPP Asrama', 'Fasilitas Asrama', 'Injar Indent', 'Orang Tua Asuh', 'Beasiswa Cindekia', 'Donasi Rumah Quran', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select></div>
            <div class="col-md-2"><label class="form-label">Unit (opsional)</label><select name="unit_id"
                    class="form-select">
                    <option value="">-</option><?php $__currentLoopData = $units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <tbody><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($i->date->format('d/m/Y')); ?></td>
                    <td><?php echo e($i->category); ?></td>
                    <td><?php echo e($i->description ?: '—'); ?></td>
                    <td><?php echo e($i->unit?->name ?: '—'); ?></td>
                    <td>Rp <?php echo e(number_format($i->amount, 0, ',', '.')); ?></td>
            </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                    <td colspan="5" class="text-center muted">Belum ada transaksi.</td>
                </tr><?php endif; ?>
            </tbody>
        </table><?php echo e($items->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keuangan\resources\views/finance/income.blade.php ENDPATH**/ ?>