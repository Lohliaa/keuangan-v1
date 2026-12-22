 
<?php $__env->startSection('title', 'Anggaran'); ?> 
<?php $__env->startSection('heading', 'Manajemen Anggaran'); ?> 
<?php $__env->startSection('content'); ?>
    <div class="card p-3 mb-3">
        <form method="POST" action="<?php echo e(route('finance.budgets.store')); ?>" class="row g-2 align-items-end"><?php echo csrf_field(); ?><div
                class="col-md-3"><label class="form-label">Unit/Bidang</label><select name="unit_id" class="form-select"
                    required><?php $__currentLoopData = \App\Models\Unit::where('is_active', true)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <tbody><?php $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($b->unit->name); ?></td>
                        <td><?php echo e($b->fiscal_year); ?></td>
                        <td><?php echo e($b->category); ?></td>
                        <td>Rp <?php echo e(number_format($b->ceiling, 0, ',', '.')); ?></td>
                        <td>Rp <?php echo e(number_format($b->realization, 0, ',', '.')); ?></td>
                        <td>Rp <?php echo e(number_format($b->remaining, 0, ',', '.')); ?></td>
                        <td style="min-width:130px">
                            <div class="progress" style="height:7px">
                                <div class="progress-bar"
                                    style="width:<?php echo e($b->ceiling > 0 ? min(100, $b->realization / $b->ceiling * 100) : 0); ?>%;background:#42909B">
                                </div>
                            </div>
                        </td>
                </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div><?php echo e($budgets->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keuangan\resources\views/finance/budgets.blade.php ENDPATH**/ ?>